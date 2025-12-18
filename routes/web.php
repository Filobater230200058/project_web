<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CustomerOrderController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard & Profile routes
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/add-funds', [ProfileController::class, 'addFunds'])->name('profile.addFunds');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Products CRUD
    Route::resource('products', ProductController::class)->except(['show']);

    // Checkout (Buy)
    Route::post('/checkout/{product}', [CheckoutController::class, 'store'])->name('checkout');

    // Orders view (Admin and Employee)
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');

    // Customer orders view (Customer only)
    Route::get('/my-orders', [CustomerOrderController::class, 'index'])->name('customer.orders.index');

    // Users management (Admin only)
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    
    // Customers view (Admin only)
    Route::get('/customers', [UserController::class, 'customers'])->name('customers.index');
    
    // Security utilities
    Route::get('/security', [SecurityController::class, 'index'])->name('security.index');
    Route::get('/security/encrypt', [SecurityController::class, 'showEncryptForm'])->name('security.encrypt.form');
    Route::post('/security/encrypt', [SecurityController::class, 'encrypt'])->name('security.encrypt');
    Route::get('/security/decrypt', [SecurityController::class, 'showDecryptForm'])->name('security.decrypt.form');
    Route::post('/security/decrypt', [SecurityController::class, 'decrypt'])->name('security.decrypt');
    Route::get('/security/sign', [SecurityController::class, 'showSignForm'])->name('security.sign.form');
    Route::post('/security/sign', [SecurityController::class, 'sign'])->name('security.sign');
    Route::get('/security/verify', [SecurityController::class, 'showVerifyForm'])->name('security.verify.form');
    Route::post('/security/verify', [SecurityController::class, 'verify'])->name('security.verify');
    Route::get('/security/webcrypto-demo', [SecurityController::class, 'webCryptoDemo'])->name('security.webcrypto.demo');
});

// Social Login Routes
Route::get('/auth/{provider}/redirect', [App\Http\Controllers\Auth\SocialiteController::class, 'redirectToProvider'])->name('social.login');
Route::get('/auth/{provider}/callback', [App\Http\Controllers\Auth\SocialiteController::class, 'handleProviderCallback'])->name('social.callback');

require __DIR__.'/auth.php';
use App\Http\Controllers\Auth\GoogleController;

Route::get('auth/google', [GoogleController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('auth/google/callback', [GoogleController::class, 'handleGoogleCallback']);
