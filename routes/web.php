<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;

// Home page
Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::get('/tes', [DashboardController::class, 'tes'])->name('tes');

// Login routes
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Dashboard routes
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('is_admin');

// Admin Product routes
Route::middleware(['auth', 'is_admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('products', ProductController::class);
});

// Public Product routes
Route::get('/products', [ProductController::class, 'publicCategories'])->name('products.categories');
Route::get('/products/category/{category}', [ProductController::class, 'publicByCategory'])->name('products.category');
Route::get('/products/{slug}', [ProductController::class, 'publicShow'])->name('products.show');

