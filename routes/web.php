<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/variants/{variant}', [ProductController::class, 'showVariant'])
    ->name('variants.show');

// Modul 3: Pemesanan Produk
Route::middleware('auth')->group(function () {
    Route::get('/pesanan/buat', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/saya', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Modul 6: Kuota Produksi (WBS 5.3.3)
Route::get('/kuota-produksi', [ProductionScheduleController::class, 'index'])
    ->name('schedules.index');
Route::post('/kuota-produksi', [ProductionScheduleController::class, 'store'])
    ->name('schedules.store');
Route::put('/kuota-produksi/{schedule}', [ProductionScheduleController::class, 'update'])
    ->name('schedules.update');
Route::patch('/kuota-produksi/{schedule}/toggle', [ProductionScheduleController::class, 'toggle'])
    ->name('schedules.toggle');
Route::delete('/kuota-produksi/{schedule}', [ProductionScheduleController::class, 'destroy'])
    ->name('schedules.destroy');