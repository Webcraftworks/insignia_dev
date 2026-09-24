<?php

use App\Models\Redirect;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

// Website Controllers
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\ProductController as WebsiteProductController;
use App\Http\Controllers\ProductReviewController;
use App\Http\Controllers\DesignController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\RecentProjectPublicController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\AddressController;

// Website Customer Authentication
use App\Http\Controllers\Auth\CustomerAuthController;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CustomerController;
use App\Http\Controllers\Admin\ReviewController;
use App\Http\Controllers\Admin\BlogPostController;
use App\Http\Controllers\Admin\RecentProjectController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\CouponController;
use App\Http\Controllers\Admin\OrderController;


/*
|--------------------------------------------------------------------------
| WEBSITE - PUBLIC ROUTES
|--------------------------------------------------------------------------
|
| These routes are accessible without customer login.
|
*/


// Home
Route::get(
    '/',
    [HomeController::class, 'index']
)->name('home');


// About Us
Route::view(
    '/about',
    'about'
)->name('about');


// For Business
Route::view(
    '/for-business',
    'for-business'
)->name('for-business');


// Contact Us
Route::view(
    '/contact',
    'contact'
)->name('contact');


// Privacy Policy
Route::view(
    '/privacy-policy',
    'privacy-policy'
)->name('privacy-policy');


// Refund Policy
Route::view(
    '/refund-policy',
    'refund-policy'
)->name('refund-policy');


// Terms and Conditions
Route::view(
    '/terms-and-conditions',
    'terms-and-conditions'
)->name('terms-and-conditions');


// Journal / Blog
Route::view(
    '/journal',
    'journal'
)->name('journal');

Route::get(
    '/recent-projects',
    [RecentProjectPublicController::class, 'index']
)->name('recent-projects.index');

Route::get(
    '/recent-projects/{slug}',
    [RecentProjectPublicController::class, 'show']
)->name('recent-projects.show');


// Shop
Route::get(
    '/shop',
    [ShopController::class, 'index']
)->name('shop.index');


// Shop Category
Route::get(
    '/shop/{category:slug}',
    [ShopController::class, 'category']
)->name('shop.category');


// Product Details
Route::get(
    '/product/{slug}',
    [WebsiteProductController::class, 'show']
)->name('product.show');


Route::middleware('auth:web')->group(function () {
    Route::post(
        '/products/{product}/reviews',
        [ProductReviewController::class, 'store']
    )->name('products.reviews.store');
});


// Product Customizer
Route::get(
    '/design/{productId}',
    [DesignController::class, 'create']
)->name('design.create');


// Save Design
Route::post(
    '/designs/save',
    [DesignController::class, 'save']
)->name('designs.save');


// Cart
Route::get(
    '/cart',
    [CartController::class, 'index']
)->name('cart.index');

Route::post(
    '/cart/coupon',
    [CartController::class, 'applyCoupon']
)->name('cart.coupon.apply');

Route::delete(
    '/cart/coupon',
    [CartController::class, 'removeCoupon']
)->name('cart.coupon.remove');


// Add To Cart
Route::post(
    '/cart/add',
    [CartController::class, 'add']
)->name('cart.add');


// Update Cart Quantity
Route::patch(
    '/cart/{key}',
    [CartController::class, 'update']
)->name('cart.update');


// Remove Cart Item
Route::delete(
    '/cart/{key}',
    [CartController::class, 'remove']
)->name('cart.remove');


/*
|--------------------------------------------------------------------------
| WEBSITE - CUSTOMER AUTHENTICATION
|--------------------------------------------------------------------------
|
| Customer uses:
| users table
| web guard
|
*/


Route::middleware('guest:web')->group(function () {

    // Customer Login Page
    Route::get(
        '/login',
        [CustomerAuthController::class, 'showLogin']
    )->name('login');


    // Customer Login Submit
    Route::post(
        '/login',
        [CustomerAuthController::class, 'login']
    )->name('login.submit');


    // Customer Register Page
    Route::get(
        '/register',
        [CustomerAuthController::class, 'showRegister']
    )->name('register');


    // Customer Register Submit
    Route::post(
        '/register',
        [CustomerAuthController::class, 'register']
    )->name('register.submit');

});


/*
|--------------------------------------------------------------------------
| WEBSITE - LOGGED IN CUSTOMER ROUTES
|--------------------------------------------------------------------------
|
| Only authenticated website customers can access these.
|
| Guard:
| auth:web
|
*/


Route::middleware('auth:web')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Checkout
    |--------------------------------------------------------------------------
    */


    // Checkout / Delivery Details
    Route::get(
        '/checkout',
        [CheckoutController::class, 'index']
    )->name('checkout.index');


    // Save Delivery Details + Create Order
    Route::post(
        '/checkout/place-order',
        [CheckoutController::class, 'placeOrder']
    )->name('checkout.place-order');


    // Payment Page
    Route::get(
        '/checkout/payment',
        [CheckoutController::class, 'payment']
    )->name('checkout.payment');


    // Create Razorpay Order
    Route::post(
        '/checkout/payment/create',
        [CheckoutController::class, 'createPayment']
    )->name('checkout.payment.create');


    // Verify Razorpay Payment
    Route::post(
        '/checkout/payment/verify',
        [CheckoutController::class, 'verifyPayment']
    )->name('checkout.payment.verify');


    // Order Success Page
    Route::get(
        '/order/{order}/success',
        [CheckoutController::class, 'success']
    )->name('order.success');


    /*
    |--------------------------------------------------------------------------
    | Customer Orders
    |--------------------------------------------------------------------------
    |
    | Temporary route for now.
    | Later this will use OrderController.
    |
    */


    Route::get(
        '/orders',
        [AccountController::class, 'orders']
    )->name('orders.index');

    Route::get(
        '/orders/{order}',
        [AccountController::class, 'showOrder']
    )->name('orders.show');

    Route::get(
        '/account/profile',
        [AccountController::class, 'profile']
    )->name('account.profile');

    Route::put(
        '/account/profile',
        [AccountController::class, 'updateProfile']
    )->name('account.profile.update');

    Route::get(
        '/account/orders',
        [AccountController::class, 'orders']
    )->name('account.orders');

    Route::get(
        '/account/addresses',
        [AccountController::class, 'addresses']
    )->name('account.addresses');

    Route::post(
        '/account/addresses',
        [AddressController::class, 'store']
    )->name('account.addresses.store');

    Route::patch(
        '/account/addresses/{address}/default',
        [AddressController::class, 'setDefault']
    )->name('account.addresses.default');

    Route::delete(
        '/account/addresses/{address}',
        [AddressController::class, 'destroy']
    )->name('account.addresses.destroy');


    /*
    |--------------------------------------------------------------------------
    | Customer Logout
    |--------------------------------------------------------------------------
    |
    | IMPORTANT:
    | Only web/customer guard will be logged out.
    | Admin session will NOT be affected.
    |
    */


    Route::post(
        '/logout',
        [CustomerAuthController::class, 'logout']
    )->name('logout');

});


/*
|--------------------------------------------------------------------------
| ADMIN AUTHENTICATION
|--------------------------------------------------------------------------
|
| Admin uses:
| admins table
| admin guard
|
| Admin login:
| /admin/login
|
*/


Route::prefix('admin')
    ->name('admin.')
    ->middleware('guest:admin')
    ->group(function () {

        // Admin Login Page
        Route::get(
            '/login',
            [AdminAuthController::class, 'showLogin']
        )->name('login');


        // Admin Login Submit
        Route::post(
            '/login',
            [AdminAuthController::class, 'login']
        )->name('login.submit');

    });


/*
|--------------------------------------------------------------------------
| ADMIN PANEL
|--------------------------------------------------------------------------
|
| IMPORTANT:
|
| auth:admin means ONLY admin guard.
|
| Customer logout/login will NOT affect admin.
| Admin logout/login will NOT affect customer.
|
*/


Route::middleware('auth:admin')
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Admin Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [DashboardController::class, 'index']
        )->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Admin Logout
        |--------------------------------------------------------------------------
        |
        | Uses AdminAuthController.
        |
        */

        Route::post(
            '/logout',
            [AdminAuthController::class, 'logout']
        )->name('logout');


        /*
        |--------------------------------------------------------------------------
        | Product Management
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'products',
            ProductController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Product Variants
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'product-variants',
            ProductVariantController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Product Images
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'product-images',
            ProductImageController::class
        );


        /*
        |--------------------------------------------------------------------------
        | Categories
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'categories',
            CategoryController::class
        );


        Route::resource(
            'blog-posts',
            BlogPostController::class
        );

        Route::resource(
            'recent-projects',
            RecentProjectController::class
        );

        Route::delete(
            'recent-projects/{recentProject}/media/{media}',
            [RecentProjectController::class, 'destroyMedia']
        )->name('recent-projects.media.destroy');

        Route::resource(
            'redirects',
            RedirectController::class
        );

        Route::resource(
            'announcements',
            AnnouncementController::class
        );

        Route::resource(
            'coupons',
            CouponController::class
        );

        Route::resource(
            'orders',
            OrderController::class
        );

        Route::get(
            'customers',
            [CustomerController::class, 'index']
        )->name('customers.index');

        Route::get(
            'customers/create',
            [CustomerController::class, 'create']
        )->name('customers.create');

        Route::post(
            'customers',
            [CustomerController::class, 'store']
        )->name('customers.store');

        Route::get(
            'customers/{customer}/edit',
            [CustomerController::class, 'edit']
        )->name('customers.edit');

        Route::put(
            'customers/{customer}',
            [CustomerController::class, 'update']
        )->name('customers.update');

        Route::delete(
            'customers/{customer}',
            [CustomerController::class, 'destroy']
        )->name('customers.destroy');


        Route::get(
            'reviews',
            [ReviewController::class, 'index']
        )->name('reviews.index');

        Route::get(
            'reviews/create',
            [ReviewController::class, 'create']
        )->name('reviews.create');

        Route::post(
            'reviews',
            [ReviewController::class, 'store']
        )->name('reviews.store');

        Route::post(
            'reviews/{review}/approve',
            [ReviewController::class, 'approve']
        )->name('reviews.approve');

        Route::post(
            'reviews/{review}/reject',
            [ReviewController::class, 'reject']
        )->name('reviews.reject');

        Route::delete(
            'reviews/{review}',
            [ReviewController::class, 'destroy']
        )->name('reviews.destroy');

    });

Route::fallback(function (Request $request) {
    $normalizePath = function (string $value): string {
        $value = trim($value);

        if ($value === '') {
            return '/';
        }

        $parsed = parse_url($value);
        $path = $parsed['path'] ?? $value;
        $path = preg_replace('#/+#', '/', $path);
        $path = '/'.trim((string) $path, '/');

        return $path === '' ? '/' : $path;
    };

    $requestCandidates = array_values(array_unique([
        $normalizePath($request->path()),
        $normalizePath($request->url()),
        $normalizePath($request->getSchemeAndHttpHost().'/'.$request->path()),
        $normalizePath('/'.$request->path()),
    ]));

    $redirect = Redirect::all()->first(function ($redirect) use ($requestCandidates, $normalizePath) {
        $storedCandidates = array_values(array_unique([
            $normalizePath($redirect->old_url),
            strtolower($normalizePath($redirect->old_url)),
        ]));

        foreach ($requestCandidates as $requestCandidate) {
            foreach ($storedCandidates as $storedCandidate) {
                if (strtolower((string) $requestCandidate) === strtolower((string) $storedCandidate)) {
                    return true;
                }
            }
        }

        return false;
    });

    if (! $redirect) {
        abort(404);
    }

    $target = trim((string) $redirect->new_url);

    if ($target === '') {
        abort(500, 'Redirect target cannot be empty.');
    }

    if (! preg_match('/^(https?:)?\/\//i', $target) && ! str_starts_with($target, '/')) {
        $target = '/'.$target;
    }

    return redirect()->to($target, (int) $redirect->redirect_type ?: 302);
});
