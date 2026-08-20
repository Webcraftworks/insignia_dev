<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Design;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(Request $request): View
    {
        $cart = $request->session()->get('cart', []);

       $items = collect($cart)->map(function ($item) use ($request) {

            $product = Product::with('images')
                ->find($item['product_id']);

            if (!$product) {
                return null;
            }

            $variant = null;

            if (!empty($item['variant_id'])) {

                $variant = ProductVariant::where(
                    'id',
                    $item['variant_id']
                )
                    ->where(
                        'product_id',
                        $product->id
                    )
                    ->first();
            }

            if (!$variant) {
                return null;
            }

            $design = null;

            if (!empty($item['design_id'])) {

                $designQuery = Design::where(
                    'id',
                    $item['design_id']
                );

                if (auth('web')->check()) {

                    // Logged-in customer:
                    // Design must belong to this customer.
                    $design = $designQuery
                        ->where(
                            'user_id',
                            auth('web')->id()
                        )
                        ->first();

                } else {

                    // Guest:
                    // Design must belong to current session.
                    $savedDesigns = $request->session()->get(
                        'saved_designs',
                        []
                    );

                    $design = $designQuery
                        ->whereNull('user_id')
                        ->whereIn(
                            'id',
                            $savedDesigns
                        )
                        ->first();
                }
            }

            $unitPrice = $variant->price_override
                ?? $product->base_price;

            return [
                'key' => $item['key'],
                'design' => $design,
                'product' => $product,
                'variant' => $variant,
                'design_id' => $item['design_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price' => (float) $unitPrice,
                'subtotal' =>
                    (float) $unitPrice
                    * (int) $item['quantity'],
            ];

        })->filter();

        $total = $items->sum('subtotal');

        return view(
            'cart.index',
            compact(
                'items',
                'total'
            )
        );
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'variant_id' => [
                'required',
                'integer',
                'exists:product_variants,id',
            ],

            'design_id' => [
                'required',
                'integer',
                'exists:designs,id',
            ],

            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $product = Product::findOrFail(
            $validated['product_id']
        );

        // Variant must belong to this product
        $variant = ProductVariant::where(
            'id',
            $validated['variant_id']
        )
            ->where(
                'product_id',
                $product->id
            )
            ->firstOrFail();

        // Design ownership validation
        $designQuery = Design::where(
            'id',
            $validated['design_id']
        );

        if (auth('web')->check()) {

            // Logged-in customer:
            // Design must belong to current customer.
            $design = $designQuery
                ->where(
                    'user_id',
                    auth('web')->id()
                )
                ->first();

        } else {

            // Guest customer:
            // Design must belong to current browser session.
            $savedDesigns = $request->session()->get(
                'saved_designs',
                []
            );

            $design = $designQuery
                ->whereNull('user_id')
                ->whereIn(
                    'id',
                    $savedDesigns
                )
                ->first();
        }

        if (!$design) {

            return back()->with(
                'error',
                'Invalid design selected.'
            );
        }

        // Server-side stock validation
        if (
            $validated['quantity'] >
            $variant->stock_quantity
        ) {
            return back()->with(
                'error',
                'Requested quantity is not available.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | IMPORTANT
        |--------------------------------------------------------------------------
        | Price comes ONLY from database.
        | Never trust price sent by browser.
        */

        $unitPrice = $variant->price_override
            ?? $product->base_price;

        $cart = $request->session()->get(
            'cart',
            []
        );

        $key = implode('-', [
            $product->id,
            $variant->id,
            $design->id,
        ]);

        if (isset($cart[$key])) {

            $newQuantity =
                $cart[$key]['quantity']
                + $validated['quantity'];

            if (
                $newQuantity >
                $variant->stock_quantity
            ) {
                return back()->with(
                    'error',
                    'Requested quantity exceeds available stock.'
                );
            }

            $cart[$key]['quantity'] =
                $newQuantity;

        } else {

            $cart[$key] = [
                'key' => $key,

                'product_id' =>
                    $product->id,

                'variant_id' =>
                    $variant->id,

                'design_id' =>
                    $design->id,

                'quantity' =>
                    $validated['quantity'],
            ];
        }

        $request->session()->put(
            'cart',
            $cart
        );

        return redirect()
            ->route('cart.index')
            ->with(
                'success',
                'Product added to cart successfully.'
            );
    }

    public function remove(
        Request $request,
        string $key
    ): RedirectResponse {

        $cart = $request->session()->get(
            'cart',
            []
        );

        unset($cart[$key]);

        $request->session()->put(
            'cart',
            $cart
        );

        return back()->with(
            'success',
            'Item removed from cart.'
        );
    }

    public function update(
        Request $request,
        string $key
    ): RedirectResponse|\Illuminate\Http\JsonResponse {

        $validated = $request->validate([
            'quantity' => [
                'required',
                'integer',
                'min:1',
            ],
        ]);

        $cart = $request->session()->get('cart', []);

        if (!isset($cart[$key])) {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Cart item not found.',
                ], 404);
            }

            return back()->with(
                'error',
                'Cart item not found.'
            );
        }

        $item = $cart[$key];

        $product = Product::find(
            $item['product_id']
        );

        if (!$product) {

            unset($cart[$key]);

            $request->session()->put(
                'cart',
                $cart
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product is no longer available.',
                ], 422);
            }

            return back()->with(
                'error',
                'Product is no longer available.'
            );
        }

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

            unset($cart[$key]);

            $request->session()->put(
                'cart',
                $cart
            );

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Product variant is no longer available.',
                ], 422);
            }

            return back()->with(
                'error',
                'Product variant is no longer available.'
            );
        }

        if (
            $validated['quantity']
            > $variant->stock_quantity
        ) {

            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' =>
                        'Only ' .
                        $variant->stock_quantity .
                        ' items are available.',
                ], 422);
            }

            return back()->with(
                'error',
                'Only ' .
                $variant->stock_quantity .
                ' items are available.'
            );
        }

        $cart[$key]['quantity'] =
            $validated['quantity'];

        $request->session()->put(
            'cart',
            $cart
        );

        $unitPrice = $variant->price_override
            ?? $product->base_price;

        $subtotal =
            (float) $unitPrice
            * (int) $validated['quantity'];

        $total = collect($cart)->sum(
            function ($cartItem) {

                $product = Product::find(
                    $cartItem['product_id']
                );

                if (!$product) {
                    return 0;
                }

                $variant = ProductVariant::where(
                    'id',
                    $cartItem['variant_id']
                )
                    ->where(
                        'product_id',
                        $product->id
                    )
                    ->first();

                if (!$variant) {
                    return 0;
                }

                $price = $variant->price_override
                    ?? $product->base_price;

                return (float) $price
                    * (int) $cartItem['quantity'];
            }
        );

        $cartCount = collect($cart)->sum(
            'quantity'
        );

        if ($request->expectsJson()) {

            return response()->json([
                'success' => true,
                'quantity' =>
                    (int) $validated['quantity'],
                'subtotal' =>
                    number_format($subtotal, 2),
                'total' =>
                    number_format($total, 2),
                'cart_count' =>
                    (int) $cartCount,
            ]);
        }

        return back()->with(
            'success',
            'Cart updated successfully.'
        );
    }
}
