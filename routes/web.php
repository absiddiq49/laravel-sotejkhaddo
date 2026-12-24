<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\StorefrontController;
use Illuminate\Support\Facades\Route;

// ============================================================
// Storefront Routes (Bangladeshi Customer Experience)
// ============================================================
Route::get('/', [StorefrontController::class, 'home'])->name('home');
Route::get('/product/{product:slug}', [StorefrontController::class, 'product'])->name('product.show');

// Session Cart
Route::post('/cart/add', [StorefrontController::class, 'addToCart'])->name('cart.add');
Route::post('/cart/update', [StorefrontController::class, 'updateCart'])->name('cart.update');

// Paper-Clip Order Memo Checkout & Tracking
Route::get('/order', [StorefrontController::class, 'orderPage'])->name('order.page');
Route::post('/order', [StorefrontController::class, 'placeOrder'])->name('order.store');
Route::get('/order/{order:order_number}', [StorefrontController::class, 'orderSuccess'])->name('order.success');
Route::get('/track', [StorefrontController::class, 'track'])->name('order.track');

// ============================================================
// Admin Panel Routes (Easy Business Management)
// ============================================================
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminController::class, 'login'])->name('login.post');

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');

        // Orders & Export & Invoice
        Route::get('/orders', [AdminController::class, 'orders'])->name('orders');
        Route::get('/orders/export', [AdminController::class, 'exportOrders'])->name('orders.export');
        Route::patch('/orders/{order}/status', [AdminController::class, 'updateOrderStatus'])->name('orders.status');
        Route::get('/orders/{order}/invoice', [AdminController::class, 'invoice'])->name('orders.invoice');

        // Products CRUD
        Route::get('/products', [AdminController::class, 'products'])->name('products');
        Route::get('/products/create', [AdminController::class, 'createProduct'])->name('products.create');
        Route::post('/products', [AdminController::class, 'storeProduct'])->name('products.store');
        Route::get('/products/{product}/edit', [AdminController::class, 'editProduct'])->name('products.edit');
        Route::put('/products/{product}', [AdminController::class, 'updateProduct'])->name('products.update');
        Route::delete('/products/{product}', [AdminController::class, 'destroyProduct'])->name('products.destroy');

        // Seasonal Hero Banners / Slides CRUD
        Route::get('/banners', [AdminController::class, 'banners'])->name('banners');
        Route::post('/banners', [AdminController::class, 'storeBanner'])->name('banners.store');
        Route::patch('/banners/{banner}/toggle', [AdminController::class, 'toggleBanner'])->name('banners.toggle');
        Route::delete('/banners/{banner}', [AdminController::class, 'destroyBanner'])->name('banners.destroy');
    });
});
