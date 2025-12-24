<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductDetailController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Umkm;
use App\Http\Controllers\UmkmPublicController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/search', [SearchController::class, 'index'])->name('search');
Route::get('/produk/{product}', [ProductDetailController::class, 'show'])->name('products.show');
Route::get('/toko/{umkm}', [UmkmPublicController::class, 'show'])->name('umkm.public');

// Dashboard redirect based on role
Route::get('/dashboard', function () {
    if (auth()->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('umkm.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Cart & Checkout routes (authenticated users)
Route::middleware('auth')->group(function () {
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
    Route::post('/cart/add/{product}', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/cart/{item}', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/cart/{item}', [CartController::class, 'remove'])->name('cart.remove');

    Route::get('/checkout', [CheckoutController::class, 'index'])->name('checkout.index');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::get('/order/{order}/success', [CheckoutController::class, 'success'])->name('checkout.success');
});

// Admin routes
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::get('/dashboard', [Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('umkm', Admin\UmkmController::class);
    Route::resource('products', Admin\ProductController::class);
    Route::resource('categories', Admin\CategoryController::class);
});

// UMKM Owner routes
Route::prefix('umkm-panel')->middleware(['auth', 'umkm'])->name('umkm.')->group(function () {
    Route::get('/dashboard', [Umkm\DashboardController::class, 'index'])->name('dashboard');
    Route::resource('products', Umkm\ProductController::class);
    Route::get('/profile', [Umkm\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [Umkm\ProfileController::class, 'update'])->name('profile.update');
    Route::get('/profile/create', [Umkm\ProfileController::class, 'create'])->name('profile.create');
    Route::post('/profile', [Umkm\ProfileController::class, 'store'])->name('profile.store');
    Route::get('/settings', [Umkm\SettingsController::class, 'index'])->name('settings');
    Route::put('/settings', [Umkm\SettingsController::class, 'update'])->name('settings.update');
    Route::get('/service', [Umkm\ServiceController::class, 'index'])->name('service');
    Route::get('/orders', [Umkm\OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [Umkm\OrderController::class, 'show'])->name('orders.show');
    Route::patch('/orders/{order}/status', [Umkm\OrderController::class, 'updateStatus'])->name('orders.status');
});

// User profile routes (Breeze)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';

