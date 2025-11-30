<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\OrderController;

// ADMIN CONTROLLERS
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminProductController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminAuthController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/home', [HomeController::class, 'index']);
Route::get('/shop', [ShopController::class, 'index'])->name('shop');
Route::get('/product/{id}', [ShopController::class, 'show'])->name('product.show');


/*
|--------------------------------------------------------------------------
| ADMIN LOGIN ROUTES (SEPARATE LOGIN)
|--------------------------------------------------------------------------
*/
Route::get('/admin/login', [AdminAuthController::class, 'showLoginForm'])
    ->middleware('guest')
    ->name('admin.login');

Route::post('/admin/login', [AdminAuthController::class, 'login'])
    ->name('admin.login.submit');

Route::post('/admin/logout', [AdminAuthController::class, 'logout'])
    ->name('admin.logout');


/*
|--------------------------------------------------------------------------
| SOCIAL LOGIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/auth/google', [SocialAuthController::class, 'googleRedirect']);
    Route::get('/auth/google/callback', [SocialAuthController::class, 'googleCallback']);

    Route::get('/auth/facebook', [SocialAuthController::class, 'facebookRedirect']);
    Route::get('/auth/facebook/callback', [SocialAuthController::class, 'facebookCallback']);
});


/*
|--------------------------------------------------------------------------
| USER ROUTES (AUTH REQUIRED)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // Cart
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{id}', [CartController::class, 'add'])->name('cart.add');
    Route::post('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
    Route::get('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');

    // Checkout
    Route::get('/checkout', [CheckoutController::class, 'index']);
    Route::get('/checkout/success', [CheckoutController::class, 'success']);
    Route::get('/checkout/success-final/{orderId}', [CheckoutController::class, 'successFinal']);
    Route::get('/checkout/processing', fn () => view('pages.payment-processing'));
    Route::get('/checkout/cancel', fn () => view('pages.checkout-cancel'))->name('checkout.cancel');

    // Orders
    Route::get('/orders', [OrderController::class, 'index']);
    Route::get('/orders/{id}', [OrderController::class, 'show']);
    Route::post('/orders/create/after-payment', [OrderController::class, 'storeAfterPayment']);

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Cancel Order
Route::patch('/orders/{id}/cancel', [OrderController::class, 'cancel'])
     ->name('orders.cancel')
     ->middleware('auth');


/*
|--------------------------------------------------------------------------
| ADMIN PANEL ROUTES (AUTH:ADMIN)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Redirect /admin → /admin/dashboard
        Route::get('/', function () {
            return redirect()->route('admin.dashboard');
        });

        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])
            ->name('dashboard');

        // Products
        Route::get('/products', [AdminProductController::class, 'index'])->name('products');
        Route::get('/products/create', [AdminProductController::class, 'create'])->name('products.create');
        Route::post('/products', [AdminProductController::class, 'store'])->name('products.store');
        Route::get('/products/{id}/edit', [AdminProductController::class, 'edit'])->name('products.edit');
        Route::post('/products/{id}/update', [AdminProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{id}', [AdminProductController::class, 'destroy'])->name('products.delete');

        // Categories
        Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories');
        Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
        Route::delete('/categories/{id}', [AdminCategoryController::class, 'destroy'])->name('categories.delete');

        // Orders
        Route::get('/orders', [AdminOrderController::class, 'index'])->name('orders');
        Route::post('/orders/{id}/update', [AdminOrderController::class, 'updateStatus'])->name('orders.update');
        Route::get('/orders/{id}/view', [AdminOrderController::class, 'view'])->name('orders.view');

        // Users
        Route::get('/users', [AdminUserController::class, 'index'])->name('users');
        Route::get('/users/{id}/view', [AdminUserController::class, 'show'])->name('users.view');
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy'])->name('users.delete');
    });


/*
|--------------------------------------------------------------------------
| USER LOGIN OVERRIDE
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthenticatedSessionController::class, 'create'])
    ->middleware('guest')
    ->name('login');

require __DIR__.'/auth.php';
