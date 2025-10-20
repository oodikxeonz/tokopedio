<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SellerController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard utama (untuk semua user login & verified)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Profile routes (user)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Seller routes
Route::middleware(['auth', 'verified', 'role:seller'])->group(function () {
        Route::resource('seller', SellerController::class);
        Route::resource('pesanan', ProdukController::class);
        Route::patch('/pesanan/{id}/status', [ProdukController::class, 'updateStatus'])->name('seller.updateStatus');
    });

// Order routes (user)
Route::middleware(['auth'])->group(function () {
    Route::get('/order/{id}', [OrderController::class, 'show'])->name('order.show'); // form order
    Route::post('/order/{id}', [OrderController::class, 'store'])->name('order.store'); // simpan order
    Route::get('/orders/history', [OrderController::class, 'history'])->name('orders.history'); // riwayat semua order
    Route::get('/order/{id}/detail', [OrderController::class, 'detail'])->name('order.detail'); // detail order
});
 


require __DIR__ . '/auth.php';
