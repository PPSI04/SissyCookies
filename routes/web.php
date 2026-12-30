<?php

use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProductionScheduleController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// --- Modul Informasi Produk & Stok (WBS 5.1.2) ---
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/variants/{variant}', [ProductController::class, 'showVariant'])->name('variants.show');

// --- Autentikasi (laravel/ui) ---
Auth::routes();

// Tujuan setelah login: Admin ke dashboard, Customer ke katalog
Route::get('/home', function () {
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('home.redirect');

// --- Modul Transaksi & Total Otomatis (WBS 5.2.2) ---
require __DIR__.'/billing.php';

// --- Modul Pengelolaan & Konfirmasi Pesanan (WBS 5.2.1) ---
require __DIR__.'/admin.php';

// --- Modul Pemesanan Produk ---
Route::middleware('auth')->group(function () {
    Route::get('/pesanan/buat', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan/preview', [OrderController::class, 'preview'])->name('orders.preview');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/saya', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// --- Modul Kuota Produksi (WBS 5.3.3) ---
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::view('/dashboard', 'admin.dashboard')->name('dashboard');

        Route::get('/kuota-produksi', [ProductionScheduleController::class, 'index'])->name('schedules.index');
        Route::post('/kuota-produksi', [ProductionScheduleController::class, 'store'])->name('schedules.store');
        Route::put('/kuota-produksi/{schedule}', [ProductionScheduleController::class, 'update'])->name('schedules.update');
        Route::patch('/kuota-produksi/{schedule}/toggle', [ProductionScheduleController::class, 'toggle'])->name('schedules.toggle');
        Route::delete('/kuota-produksi/{schedule}', [ProductionScheduleController::class, 'destroy'])->name('schedules.destroy');
    });