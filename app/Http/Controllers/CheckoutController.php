<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Design;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Http\JsonResponse;
use Razorpay\Api\Api;

class CheckoutController extends Controller
{
    private function orderSupportsCod(Order $order): bool
    {
        return $order->items->contains(function ($item) {
            $product = $item->product;

            if (!$product) {
                return false;
            }

            return (bool) ($product->coupon_available ?? false)
                && (float) ($product->advance_amount ?? 0) > 0;
        });
    }

    private function resolveOrderAdvanceAmount(Order $order): float
    {
        $advanceAmount = $order->items
            ->filter(function ($item) {
                $product = $item->product;

                if (!$product) {
                    return false;
                }

                return (bool) ($product->coupon_available ?? false);
            })
            ->sum(function ($item) {
                return (float) ($item->product?->advance_amount ?? 0);
            });

        return max(0.0, (float) $advanceAmount);
    }

    private function resolveAppliedCouponMeta(Request $request): array
    {
        $sessionCoupon = $request->session()->get('applied_coupon');
        $couponCode = trim((string) ($request->session()->get('applied_coupon.code') ?? ($sessionCoupon['code'] ?? '')));
        $couponDiscount = (float) $request->session()->get('coupon_discount', 0);

        if ($couponCode === '' && is_array($sessionCoupon) && !empty($sessionCoupon['code'])) {
            $couponCode = trim((string) $sessionCoupon['code']);
        }

        return [
            'code' => $couponCode,
            'discount' => $couponDiscount,
        ];
    }

    public function index(Request $request): View|RedirectResponse
    {
        $cart = $request->session()->get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Your cart is empty.');
        }

        $items = collect($cart)->map(function ($item) {

            $product = Product::find($item['product_id']);

            if (!$product) {
                return null;
            }

            $variant = null;

            if (!empty($item['variant_id'])) {
                $variant = ProductVariant::find(
                    $item['variant_id']
                );
            }

            $unitPrice = $variant?->price_override
                ?? $product->base_price;

            return [
                'key' => $item['key'],
                'product' => $product,
                'variant' => $variant,
                'design_id' => $item['design_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => (float) $unitPrice,
                'subtotal' => (float) $unitPrice * $item['quantity'],
            ];

        })->filter();

        $summary = CartController::resolveCartSummary(
            $cart,
            $request->session()->get('applied_coupon.code')
        );

        $total = $summary['subtotal'];
        $discount = $summary['discount'];
        $grandTotal = $summary['total'];
        $user = Auth::user();

        $savedAddresses = $user instanceof \App\Models\User
            ? $user->addresses()->orderByDesc('is_default')->get()
            : collect();

        return view('checkout.index', compact(
            'items',
            'total',
            'discount',
            'grandTotal',
            'savedAddresses'
        ));
    }


    public function placeOrder(
        Request $request
    ): RedirectResponse {

        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
            ],

            'phone' => [
                'required',
                'string',
                'regex:/^[6-9][0-9]{9}$/',
            ],

            'address_line_1' => [
                'required',
                'string',
                'max:255',
            ],

            'address_line_2' => [
                'nullable',
                'string',
                'max:255',
            ],

            'landmark' => [
                'nullable',
                'string',
                'max:255',
            ],

            'city' => [
                'required',
                'string',
                'max:100',
            ],

            'state' => [
                'required',
                'string',
                'max:100',
            ],

            'pincode' => [
                'required',
                'digits:6',
            ],
            'saved_address_id' => [
                'nullable',
                'exists:addresses,id',
            ],
        ]);

        $selectedAddress = null;

        if ($request->filled('saved_address_id')) {
            $user = Auth::user();

            if ($user instanceof \App\Models\User) {
                $selectedAddress = $user->addresses()->find($request->saved_address_id);
            } else {
                $selectedAddress = null;
            }
        }

        if ($selectedAddress) {
            $validated['address_line_1'] = $selectedAddress->address_line;
            $validated['address_line_2'] = '';
            $validated['landmark'] = '';
            $validated['city'] = $selectedAddress->city;
            $validated['state'] = $selectedAddress->state;
            $validated['pincode'] = $selectedAddress->pincode;
        }

        $cart = $request->session()->get(
            'cart',
            []
        );


        if (empty($cart)) {

            return redirect()
                ->route('cart.index')
                ->with(
                    'error',
                    'Your cart is empty.'
                );
        }


        try {

            $order = DB::transaction(function () use (
                $cart,
                $request,
                $validated
            ) {

                $sessionCoupon = $this->resolveAppliedCouponMeta($request);
                $summary = CartController::resolveCartSummary(
                    $cart,
                    $sessionCoupon['code']
                );

                $total = $summary['total'];
                $couponCode = $sessionCoupon['code'];
                $couponDiscount = (float) ($sessionCoupon['discount'] > 0 ? $sessionCoupon['discount'] : $summary['discount']);

                $orderItems = [];


                foreach ($cart as $item) {

                    /*
                    |--------------------------------------------------------------------------
                    | PRODUCT
                    |--------------------------------------------------------------------------
                    */

                    $product = Product::find(
                        $item['product_id']
                    );

                    if (!$product) {

                        throw new \RuntimeException(
                            'Product is no longer available.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | VARIANT
                    |--------------------------------------------------------------------------
                    */

                    $variant = ProductVariant::where(
                        'id',
                        $item['variant_id']
                    )
                        ->where(
                            'product_id',
                            $product->id
                        )
                        ->first();

                    if (!$variant) {

                        throw new \RuntimeException(
                            'Product variant is no longer available.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | QUANTITY
                    |--------------------------------------------------------------------------
                    */

                    $quantity = (int) $item['quantity'];

                    if ($quantity < 1) {

                        throw new \RuntimeException(
                            'Invalid product quantity.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | STOCK
                    |--------------------------------------------------------------------------
                    */

                    if (
                        $quantity >
                        $variant->stock_quantity
                    ) {

                        throw new \RuntimeException(
                            'Only ' .
                            $variant->stock_quantity .
                            ' items are available for ' .
                            $product->name .
                            '.'
                        );
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | DESIGN
                    |--------------------------------------------------------------------------
                    */

                    $designId = $item['design_id'] ?? null;

                    if ($designId) {

                        $design = Design::where('id', $designId)
                            ->where(function ($query) {
                                $query->where('user_id', Auth::id())
                                    ->orWhere(function ($query) {
                                        $query->whereNull('user_id')
                                            ->whereIn(
                                                'id',
                                                session()->get('saved_designs', [])
                                            );
                                    });
                            })
                            ->first();

                        if (!$design) {
                            throw new \RuntimeException(
                                'Invalid customized design.'
                            );
                        }
                    }


                    /*
                    |--------------------------------------------------------------------------
                    | PRICE
                    |--------------------------------------------------------------------------
                    | NEVER use price from browser/session.
                    */

                    $unitPrice =
                        $variant->price_override
                        ?? $product->base_price;


                    $subtotal =
                        (float) $unitPrice
                        * $quantity;

                    $orderItems[] = [

                        'product_id' =>
                            $product->id,

                        'variant_id' =>
                            $variant->id,

                        'quantity' =>
                            $quantity,

                        'unit_price' =>
                            $unitPrice,

                        'design_id' =>
                            $designId,

                        'final_design_image_path' =>
                            $designId ? ($design?->logo_image_path ?? $design?->design_image_path ?? null) : null,
                    ];
                }


                /*
                |--------------------------------------------------------------------------
                | ORDER
                |--------------------------------------------------------------------------
                */

                $shippingAddress = trim(implode(', ', array_filter([
                    $validated['address_line_1'] ?? null,
                    $validated['address_line_2'] ?? null,
                    $validated['landmark'] ?? null,
                    $validated['city'] ?? null,
                    $validated['state'] ?? null,
                    $validated['pincode'] ?? null,
                ], function ($value) {
                    return $value !== null && $value !== '';
                })));

                if ($shippingAddress === '') {
                    throw new \RuntimeException('Please provide a valid shipping address before placing the order.');
                }

                $order = Order::create([

                    'user_id' =>
                        Auth::id(),

                    'order_number' =>
                        'INS-' .
                        now()->format('YmdHis') .
                        '-' .
                        Str::upper(
                            Str::random(5)
                        ),

                    'status' =>
                        'pending',

                    'total_amount' =>
                        $total,

                    'payment_status' =>
                        'pending',

                    'order_type' =>
                        'individual',

                    'gst_invoice_number' =>
                        null,

                    'coupon_code' =>
                        $couponCode,

                    'coupon_discount' =>
                        $couponDiscount,

                    'shipping_address' =>
                        $shippingAddress,
                ]);

                if ($couponCode !== '' || $couponDiscount > 0) {
                    $order->forceFill([
                        'coupon_code' => $couponCode,
                        'coupon_discount' => $couponDiscount,
                    ])->save();
                }


                /*
                |--------------------------------------------------------------------------
                | ORDER ITEMS
                |--------------------------------------------------------------------------
                */

                foreach ($orderItems as $item) {

                    OrderItem::create([

                        'order_id' =>
                            $order->id,

                        'product_id' =>
                            $item['product_id'],

                        'variant_id' =>
                            $item['variant_id'],

                        'quantity' =>
                            $item['quantity'],

                        'unit_price' =>
                            $item['unit_price'],

                        'design_id' =>
                            $item['design_id'],

                        'final_design_image_path' =>
                            $item['final_design_image_path'] ?? null,
                    ]);
                }


                return $order;
            });


            /*
            |--------------------------------------------------------------------------
            | Store Order ID for Payment
            |--------------------------------------------------------------------------
            */

            $request->session()->put(
                'checkout_order_id',
                $order->id
            );


            /*
            |--------------------------------------------------------------------------
            | Keep checkout details for payment page
            |--------------------------------------------------------------------------
            */

            $request->session()->put(
                'checkout',
                $validated
            );

            // Existing checkout data already contains
            // name, email, phone and full address.
            $request->session()->put(
                'checkout',
                $validated
            );

            return redirect()
                ->route('checkout.payment')
                ->with(
                    'success',
                    'Order created successfully.'
                );


        } catch (\RuntimeException $e) {

            return back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }


    public function payment(
        Request $request
    ): View|RedirectResponse {

        $checkout = $request->session()->get('checkout');
        // dd($checkout);
        if (!$checkout) {
            return redirect()
                ->route('checkout.index')
                ->with(
                    'error',
                    'Please enter your delivery details first.'
                );
        }

        $orderId = $request->session()->get(
            'checkout_order_id'
        );

        if (!$orderId) {
            return redirect()
                ->route('checkout.index')
                ->with(
                    'error',
                    'Please complete checkout first.'
                );
        }

        $order = Order::with([
            'items.product',
            'items.variant',
            'items.design',
        ])
            ->where('id', $orderId)
            ->where('user_id', Auth::id())
            ->first();

        if (!$order) {
            return redirect()
                ->route('checkout.index')
                ->with(
                    'error',
                    'Order could not be found.'
                );
        }

        $advanceAmount = $this->resolveOrderAdvanceAmount($order);
        $hasCodAvailable = $this->orderSupportsCod($order);

        return view(
            'checkout.payment',
            [
                'order' => $order,
                'checkout' => $checkout,
                'items' => $order->items,
                'total' => (float) $order->total_amount,
                'advance_amount' => $advanceAmount,
                'has_cod_available' => $hasCodAvailable,
            ]
        );
    }

    public function createPayment(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'payment_method' => [
                'required',
                'in:razorpay,cod',
            ],
        ]);

        $orderId = $request->session()->get(
            'checkout_order_id'
        );

        if (!$orderId) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 422);
        }

        /*
        |--------------------------------------------------------------------------
        | Get order ONLY from current checkout session
        |--------------------------------------------------------------------------
        */

        $order = Order::find($orderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        if ($order->payment_status !== 'pending') {
            return response()->json([
                'success' => false,
                'message' => 'This order is already paid.',
            ], 422);
        }


        /*
        |--------------------------------------------------------------------------
        | Calculate payable amount on SERVER
        |--------------------------------------------------------------------------
        */

        if ($validated['payment_method'] === 'cod') {

            if (!$this->orderSupportsCod($order)) {
                return response()->json([
                    'success' => false,
                    'message' => 'COD is not available for this order.',
                ], 422);
            }

            $advanceAmount = $this->resolveOrderAdvanceAmount($order);

            if ((float) $order->total_amount <= $advanceAmount) {
                return response()->json([
                    'success' => false,
                    'message' => 'COD is not available for this order.',
                ], 422);
            }

            $payableAmount = $advanceAmount;

            $remainingAmount =
                (float) $order->total_amount
                - $advanceAmount;

        } else {

            $payableAmount =
                (float) $order->total_amount;

            $advanceAmount =
                $payableAmount;

            $remainingAmount = 0;
        }


        /*
        |--------------------------------------------------------------------------
        | Save payment information
        |--------------------------------------------------------------------------
        */

        $order->update([
            'payment_method' =>
                $validated['payment_method'],

            'advance_amount' =>
                $advanceAmount,

            'remaining_amount' =>
                $remainingAmount,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Create Razorpay Order
        |--------------------------------------------------------------------------
        */

        $api = new Api(
            config('services.razorpay.key'),
            config('services.razorpay.secret')
        );

        $razorpayOrder = $api->order->create([

            'receipt' =>
                $order->order_number,

            'amount' =>
                (int) round(
                    $payableAmount * 100
                ),

            'currency' =>
                'INR',
        ]);

        $request->session()->put(
            'checkout_razorpay_order_id',
            $razorpayOrder['id']
        );

        return response()->json([

            'success' => true,

            'key' =>
                config('services.razorpay.key'),

            'razorpay_order_id' =>
                $razorpayOrder['id'],

            'amount' =>
                $razorpayOrder['amount'],

            'currency' =>
                $razorpayOrder['currency'],

            'order_number' =>
                $order->order_number,

            'payment_method' =>
                $validated['payment_method'],

        ]);
    }


    public function verifyPayment(
            Request $request
        ): JsonResponse {

            $validated = $request->validate([
                'razorpay_payment_id' => [
                    'required',
                    'string',
                ],

                'razorpay_order_id' => [
                    'required',
                    'string',
                ],

                'razorpay_signature' => [
                    'required',
                    'string',
                ],
            ]);


            /*
            |--------------------------------------------------------------------------
            | Get current checkout order
            |--------------------------------------------------------------------------
            */

            $orderId = $request->session()->get(
                'checkout_order_id'
            );

            if (!$orderId) {

                return response()->json([
                    'success' => false,
                    'message' => 'Checkout order not found.',
                ], 422);
            }


            $order = Order::find($orderId);


            if (!$order) {

                return response()->json([
                    'success' => false,
                    'message' => 'Order not found.',
                ], 404);
            }


            /*
            |--------------------------------------------------------------------------
            | Prevent duplicate payment
            |--------------------------------------------------------------------------
            */

            if ($order->payment_status !== 'pending') {

                return response()->json([
                    'success' => false,
                    'message' => 'This order has already been processed.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Verify Razorpay Order ID belongs to this checkout
            |--------------------------------------------------------------------------
            */

            $sessionRazorpayOrderId =
                $request->session()->get(
                    'checkout_razorpay_order_id'
                );


            if (
                !$sessionRazorpayOrderId ||
                $sessionRazorpayOrderId !==
                $validated['razorpay_order_id']
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid payment order.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Razorpay API
            |--------------------------------------------------------------------------
            */

            $api = new Api(
                config('services.razorpay.key'),
                config('services.razorpay.secret')
            );


            /*
            |--------------------------------------------------------------------------
            | Verify Razorpay Signature
            |--------------------------------------------------------------------------
            */

            try {

                $api->utility->verifyPaymentSignature([
                    'razorpay_order_id' =>
                        $validated['razorpay_order_id'],

                    'razorpay_payment_id' =>
                        $validated['razorpay_payment_id'],

                    'razorpay_signature' =>
                        $validated['razorpay_signature'],
                ]);

            } catch (\Throwable $e) {

                return response()->json([
                    'success' => false,
                    'message' => 'Payment signature verification failed.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Fetch actual payment from Razorpay
            |--------------------------------------------------------------------------
            */

            try {

                $payment =
                    $api->payment->fetch(
                        $validated['razorpay_payment_id']
                    );

            } catch (\Throwable $e) {

                return response()->json([
                    'success' => false,
                    'message' => 'Unable to verify payment.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Payment must be captured
            |--------------------------------------------------------------------------
            */

            if ($payment['status'] !== 'captured') {

                return response()->json([
                    'success' => false,
                    'message' => 'Payment was not captured.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Verify amount SERVER-SIDE
            |--------------------------------------------------------------------------
            */

            if (
                (int) $payment['amount'] !==
                (int) round(
                    (float) $order->advance_amount * 100
                )
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Payment amount mismatch.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Verify Razorpay order
            |--------------------------------------------------------------------------
            */

            if (
                $payment['order_id'] !==
                $validated['razorpay_order_id']
            ) {

                return response()->json([
                    'success' => false,
                    'message' => 'Payment order mismatch.',
                ], 422);
            }


            /*
            |--------------------------------------------------------------------------
            | Payment successful
            |--------------------------------------------------------------------------
            */

            if ($order->payment_method === 'razorpay') {

                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'confirmed',
                ]);

            } else {

                /*
                |--------------------------------------------------------------------------
                | COD
                |--------------------------------------------------------------------------
                | ₹100 advance successfully paid.
                */

                $order->update([
                    'payment_status' => 'partially_paid',
                    'status' => 'confirmed',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Clear cart after successful payment
            |--------------------------------------------------------------------------
            */

            $request->session()->forget('cart');

            $request->session()->forget([
                'checkout',
                'checkout_order_id',
                'checkout_razorpay_order_id',
            ]);


            /*
            |--------------------------------------------------------------------------
            | Return success
            |--------------------------------------------------------------------------
            */

            return response()->json([
                'success' => true,
                'redirect' =>
                    route('order.success', [
                        'order' => $order->id,
                    ]),
            ]);
        }


        public function success(
            Request $request,
            Order $order
        ): View {

            return view(
                'checkout.success',
                compact('order')
            );
        }

}
