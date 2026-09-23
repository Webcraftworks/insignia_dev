<?php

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
use App\Http\Controllers\DesignController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;

// Website Customer Authentication
use App\Http\Controllers\Auth\CustomerAuthController;

// Admin Controllers
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductVariantController;
use App\Http\Controllers\Admin\ProductImageController;
use App\Http\Controllers\Admin\CategoryController;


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
        function () {
            return view('account.orders');
        }
    )->name('orders.index');

    Route::get(
        '/account/profile',
        function () {
            return view('account.profile');
        }
    )->name('account.profile');

    Route::get(
        '/account/orders',
        function () {
            return view('account.orders');
        }
    )->name('account.orders');

    Route::get(
        '/account/addresses',
        function () {
            return view('account.addresses');
        }
    )->name('account.addresses');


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

    });
