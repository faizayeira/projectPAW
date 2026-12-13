<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Admin\LoyaltyController as AdminLoyaltyController;
use App\Http\Controllers\Admin\SalesReportController;
use App\Http\Controllers\Admin\PromotionController;

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\LoyaltyController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.process');

// Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

// Katalog Produk
Route::get('/catalog', [ProductController::class, 'index'])
    ->name('catalog');

// Detail Produk
Route::get('/product/{product}', [ProductController::class, 'show'])
    ->name('product.detail');

// Fitur yang membutuhkan login
Route::middleware(['auth'])->group(function () {

    // Loyalty Card Customer
    Route::get('/loyalty-card', [LoyaltyController::class, 'index'])
        ->name('loyalty.index');

    Route::post('/loyalty-card/redeem/{id}', [LoyaltyController::class, 'redeem'])
        ->name('loyalty.redeem');

    // Profil Pengguna
    Route::get('/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Keranjang Belanja
    Route::get('/cart', [CartController::class, 'index'])
        ->name('cart.index');

    Route::post('/cart/add/{product}', [CartController::class, 'add'])
        ->name('cart.add');

    Route::patch('/cart/update/{id}', [CartController::class, 'update'])
        ->name('cart.update');

    Route::delete('/cart/remove/{id}', [CartController::class, 'destroy'])
        ->name('cart.destroy');

    // Checkout & Pembayaran QRIS
    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('checkout.index');

    Route::post('/checkout/promo-preview', [CheckoutController::class, 'previewPromo'])
        ->name('checkout.promo-preview');

    Route::post('/checkout', [CheckoutController::class, 'store'])
        ->name('checkout.store');

    Route::get('/checkout/payment/{order}', [CheckoutController::class, 'payment'])
        ->name('checkout.payment');

    Route::post('/checkout/payment/{order}/confirm', [CheckoutController::class, 'confirmPayment'])
        ->name('checkout.payment.confirm');

    Route::get('/checkout/payment/{order}/status', [CheckoutController::class, 'checkStatus'])
        ->name('checkout.payment.status');

    Route::get('/checkout/confirmation/{order}', [CheckoutController::class, 'confirmation'])
        ->name('checkout.confirmation');

    // Beli Sekarang
    Route::get('/checkout/{product}', [CheckoutController::class, 'direct'])
        ->whereNumber('product')
        ->name('checkout');

    // Riwayat Pesanan Customer
    Route::get('/orders', [OrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [OrderController::class, 'show'])
        ->whereNumber('order')
        ->name('orders.show');

    Route::post('/orders/{order}/cancel', [OrderController::class, 'cancel'])
        ->whereNumber('order')
        ->name('orders.cancel');
});

// Halaman khusus admin
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])
        ->name('dashboard');

    // Kelola Pelanggan
    Route::get('/customers', [CustomerController::class, 'index'])
        ->name('customers.index');

    // Kelola Loyalty Card
    Route::get('/loyalty', [AdminLoyaltyController::class, 'index'])
        ->name('loyalty.index');

    Route::patch('/loyalty/{id}/status', [AdminLoyaltyController::class, 'updateStatus'])
        ->name('loyalty.update-status');

    Route::put('/loyalty/settings', [AdminLoyaltyController::class, 'updateSettings'])
        ->name('loyalty.update-settings');

    Route::post('/loyalty/rewards', [AdminLoyaltyController::class, 'storeReward'])
        ->name('loyalty.rewards.store');

    Route::put('/loyalty/rewards/{reward}', [AdminLoyaltyController::class, 'updateReward'])
        ->name('loyalty.rewards.update');

    Route::patch('/loyalty/rewards/{reward}/toggle', [AdminLoyaltyController::class, 'toggleReward'])
        ->name('loyalty.rewards.toggle');

    Route::delete('/loyalty/rewards/{reward}', [AdminLoyaltyController::class, 'destroyReward'])
        ->name('loyalty.rewards.destroy');

    // Kelola Kategori
    Route::get('/categories', [AdminCategoryController::class, 'index'])
        ->name('categories.index');

    Route::post('/categories', [AdminCategoryController::class, 'store'])
        ->name('categories.store');

    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])
        ->name('categories.update');

    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
        ->name('categories.destroy');

    // Kelola Produk
    Route::get('/products', [AdminProductController::class, 'index'])
        ->name('products.index');

    Route::post('/products', [AdminProductController::class, 'store'])
        ->name('products.store');

    Route::put('/products/{product}', [AdminProductController::class, 'update'])
        ->name('products.update');

    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
        ->name('products.destroy');

    // Kelola Pesanan Admin
    Route::get('/orders', [AdminOrderController::class, 'index'])
        ->name('orders.index');

    Route::get('/orders/{order}', [AdminOrderController::class, 'show'])
        ->whereNumber('order')
        ->name('orders.show');

    Route::patch('/orders/{order}/status', [AdminOrderController::class, 'updateStatus'])
        ->whereNumber('order')
        ->name('orders.update-status');

    // Laporan Penjualan
    Route::get('/reports/sales', [SalesReportController::class, 'index'])
        ->name('reports.sales');

    // Kelola Promo dan Diskon
    Route::get('/promotions', [PromotionController::class, 'index'])
        ->name('promotions.index');

    Route::post('/promotions', [PromotionController::class, 'store'])
        ->name('promotions.store');

    Route::put('/promotions/{id}', [PromotionController::class, 'update'])
        ->name('promotions.update');

    Route::patch('/promotions/{id}/toggle', [PromotionController::class, 'toggleStatus'])
        ->name('promotions.toggle');

    Route::delete('/promotions/{id}', [PromotionController::class, 'destroy'])
        ->name('promotions.destroy');
    });

// Halaman khusus customer
Route::middleware(['role:customer'])->group(function () {

    Route::get('/customer/dashboard', function () {
        return 'Selamat datang di Dashboard Customer!';
    })->name('customer.dashboard');

});
