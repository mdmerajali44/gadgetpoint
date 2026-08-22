<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\CustomerAuthController;

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminManagementController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;

use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProductController as FrontendProductController;
use App\Http\Controllers\Frontend\ReviewController;
use App\Http\Controllers\Frontend\CartController;
use App\Http\Controllers\Frontend\CheckoutController;


/*
|--------------------------------------------------------------------------
| Frontend Home
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::middleware('guest')->group(function () {
    Route::post('/customer/login', [CustomerAuthController::class, 'login'])
        ->name('customer.login');
    Route::post('/customer/register', [CustomerAuthController::class, 'register'])
        ->name('customer.register');
});

Route::post('/customer/logout', [CustomerAuthController::class, 'logout'])
    ->middleware('auth')
    ->name('customer.logout');


/*
|--------------------------------------------------------------------------
| Frontend Products
|--------------------------------------------------------------------------
*/

Route::get(
    '/products',
    [FrontendProductController::class, 'index']
)->name('products.index');


Route::get(
    '/products/{slug}',
    [FrontendProductController::class, 'show']
)->name('products.show');


/*
|--------------------------------------------------------------------------
| Product Reviews
|--------------------------------------------------------------------------
*/

Route::post(
    '/products/{product}/reviews',
    [ReviewController::class, 'store']
)->name('reviews.store');


/*
|--------------------------------------------------------------------------
| Cart
|--------------------------------------------------------------------------
*/

Route::get(
    '/cart',
    [CartController::class, 'index']
)->name('cart.index');


Route::post(
    '/cart/add/{product}',
    [CartController::class, 'add']
)->name('cart.add');


Route::patch(
    '/cart/update/{product}',
    [CartController::class, 'update']
)->name('cart.update');


Route::delete(
    '/cart/remove/{product}',
    [CartController::class, 'remove']
)->name('cart.remove');


Route::delete(
    '/cart/clear',
    [CartController::class, 'clear']
)->name('cart.clear');


/*
|--------------------------------------------------------------------------
| Checkout / Buy Now
|--------------------------------------------------------------------------
*/

Route::get(
    '/checkout',
    [CheckoutController::class, 'index']
)->name('checkout.index');


Route::post(
    '/checkout',
    [CheckoutController::class, 'store']
)->name('checkout.store');


Route::post(
    '/buy-now/{product}',
    [CheckoutController::class, 'buyNow']
)->name('buy.now');


/*
|--------------------------------------------------------------------------
| Checkout Success
|--------------------------------------------------------------------------
*/

Route::get(
    '/checkout/success/{orderNumber}',
    [CheckoutController::class, 'success']
)->name('checkout.success');


/*
|--------------------------------------------------------------------------
| Invoice PDF
|--------------------------------------------------------------------------
*/

Route::get(
    '/checkout/success/{orderNumber}/pdf',
    [CheckoutController::class, 'downloadPdf']
)->name('checkout.pdf');


/*
|--------------------------------------------------------------------------
| Guest Admin Routes
|--------------------------------------------------------------------------
*/

Route::middleware('guest:admin')->group(function () {

    Route::get(
        '/login',
        [LoginController::class, 'showLoginForm']
    )->name('login');


    Route::post(
        '/login',
        [LoginController::class, 'login']
    )->name('login.submit');

});


/*
|--------------------------------------------------------------------------
| Protected Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->middleware('auth:admin')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/dashboard',
            [AdminController::class, 'index']
        )->name('admin.dashboard');


        /*
        |--------------------------------------------------------------------------
        | Admin Profile
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/adminprofile',
            [AdminController::class, 'adminprofile']
        )->name('admin.adminprofile');


        Route::get(
            '/profile/edit',
            [AdminController::class, 'editProfile']
        )->name('admin.profile.edit');


        Route::put(
            '/profile',
            [AdminController::class, 'updateProfile']
        )->name('admin.profile.update');


        /*
        |--------------------------------------------------------------------------
        | Change Password
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/change-password',
            [AdminController::class, 'editPassword']
        )->name('admin.password.edit');


        Route::put(
            '/change-password',
            [AdminController::class, 'updatePassword']
        )->name('admin.password.update');


        /*
        |--------------------------------------------------------------------------
        | Logout
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/logout',
            [LoginController::class, 'logout']
        )->name('logout');


        /*
        |--------------------------------------------------------------------------
        | Category List
        |--------------------------------------------------------------------------
        |
        | সব authenticated admin category list দেখতে পারবে।
        |
        */

        Route::get(
            '/categories',
            [CategoryController::class, 'index']
        )->name('admin.categories.index');


        /*
        |--------------------------------------------------------------------------
        | Admin + Super Admin Access
        |--------------------------------------------------------------------------
        |
        | Admin       = Access
        | Super Admin = Access
        | Manager     = No Access
        |
        | আপনার existing product.access middleware ব্যবহার করা হচ্ছে।
        |
        */

        Route::middleware('product.access')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Product Management
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/products',
                [ProductController::class, 'index']
            )->name('admin.products.index');


            Route::get(
                '/products/create',
                [ProductController::class, 'create']
            )->name('admin.products.create');


            Route::post(
                '/products',
                [ProductController::class, 'store']
            )->name('admin.products.store');


            Route::get(
                '/products/{product}',
                [ProductController::class, 'show']
            )->name('admin.products.show');


            Route::get(
                '/products/{product}/edit',
                [ProductController::class, 'edit']
            )->name('admin.products.edit');


            Route::put(
                '/products/{product}',
                [ProductController::class, 'update']
            )->name('admin.products.update');


            Route::delete(
                '/products/{product}',
                [ProductController::class, 'destroy']
            )->name('admin.products.destroy');


            /*
            |--------------------------------------------------------------------------
            | Order Management
            |--------------------------------------------------------------------------
            |
            | Admin এবং Super Admin order দেখতে ও manage করতে পারবে।
            | Manager access পাবে না।
            |
            */

            Route::get(
                '/orders',
                [OrderController::class, 'index']
            )->name('admin.orders.index');


            Route::get(
                '/orders/{order}',
                [OrderController::class, 'show']
            )->name('admin.orders.show');


            Route::patch(
                '/orders/{order}/status',
                [OrderController::class, 'updateStatus']
            )->name('admin.orders.status');

        });


        /*
        |--------------------------------------------------------------------------
        | Super Admin Only Routes
        |--------------------------------------------------------------------------
        */

        Route::middleware('superadmin')->group(function () {

            /*
            |--------------------------------------------------------------------------
            | Admin Management
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/admins',
                [AdminManagementController::class, 'index']
            )->name('admin.admins.index');


            Route::get(
                '/admins/create',
                [AdminManagementController::class, 'create']
            )->name('admin.admins.create');


            Route::post(
                '/admins',
                [AdminManagementController::class, 'store']
            )->name('admin.admins.store');


            Route::get(
                '/admins/{admin}',
                [AdminManagementController::class, 'show']
            )->name('admin.admins.show');


            Route::get(
                '/admins/{admin}/edit',
                [AdminManagementController::class, 'edit']
            )->name('admin.admins.edit');


            Route::put(
                '/admins/{admin}',
                [AdminManagementController::class, 'update']
            )->name('admin.admins.update');


            Route::patch(
                '/admins/{admin}/status',
                [AdminManagementController::class, 'toggleStatus']
            )->name('admin.admins.status');


            Route::delete(
                '/admins/{admin}',
                [AdminManagementController::class, 'destroy']
            )->name('admin.admins.destroy');


            /*
            |--------------------------------------------------------------------------
            | Category Management
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/categories/create',
                [CategoryController::class, 'create']
            )->name('admin.categories.create');


            Route::post(
                '/categories',
                [CategoryController::class, 'store']
            )->name('admin.categories.store');


            Route::get(
                '/categories/{category}/edit',
                [CategoryController::class, 'edit']
            )->name('admin.categories.edit');


            Route::put(
                '/categories/{category}',
                [CategoryController::class, 'update']
            )->name('admin.categories.update');


            Route::delete(
                '/categories/{category}',
                [CategoryController::class, 'destroy']
            )->name('admin.categories.destroy');

        });

    });
