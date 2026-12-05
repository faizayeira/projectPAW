<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ProductController as AdminProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])->name('home');

// Katalog Produk
Route::get('/catalog', [App\Http\Controllers\ProductController::class, 'index'])
    ->name('catalog');

// Detail Produk
Route::get('/product/{id}', [App\Http\Controllers\ProductController::class, 'show'])
    ->where('id', '[0-9]+')
    ->name('product.detail');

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

// Halaman khusus admin
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return 'Selamat datang di Dashboard Admin!';
    })->name('dashboard');

    Route::get('/categories', [AdminCategoryController::class, 'index'])
        ->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])
        ->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])
        ->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])
        ->name('categories.destroy');

    Route::get('/products', [AdminProductController::class, 'index'])
        ->name('products.index');
    Route::post('/products', [AdminProductController::class, 'store'])
        ->name('products.store');
    Route::put('/products/{product}', [AdminProductController::class, 'update'])
        ->name('products.update');
    Route::delete('/products/{product}', [AdminProductController::class, 'destroy'])
        ->name('products.destroy');
});

// Halaman khusus customer
Route::middleware(['role:customer'])->group(function () {
    Route::get('/customer/dashboard', function () {
        return 'Selamat datang di Dashboard Customer!';
    })->name('customer.dashboard');
});
