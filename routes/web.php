<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PackageReturnController;
use App\Http\Controllers\StockMutationController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\ProductInController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// 1. Route Dashboard mengarah ke Controller buatan kita
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// 2. Route CRUD untuk sistem Gudang (hanya bisa diakses kalau sudah login)
Route::middleware('auth')->group(function () {

    Route::resource('products', ProductController::class);

    Route::resource('orders', OrderController::class)->only(['index', 'create', 'store']);
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');

    Route::resource('package-returns', PackageReturnController::class)->only(['index', 'create', 'store']);

    Route::resource('product-ins', ProductInController::class)->only(['index', 'create', 'store']);

    Route::resource('suppliers', SupplierController::class);

    Route::resource('categories', CategoryController::class);

    Route::get('stock-mutations', [StockMutationController::class, 'index'])->name('stock-mutations.index');
});

// Route bawaan Breeze untuk ganti password/profile
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
