<?php

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductionScheduleController;
use Illuminate\Support\Facades\Route;


Route::get('/', [ProductController::class, 'index'])
    ->name('home');

// Modul login & hak akses
Auth::routes();

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/variants/{variant}', [ProductController::class, 'showVariant'])
    ->name('variants.show');

// --- Autentikasi (laravel/ui) ---
Auth::routes();

// Tujuan setelah login (LoginController::$redirectTo = '/home'): admin → Transactions, customer → katalog.
Route::get('/home', function () {
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.bills.index')
        : redirect()->route('home');
})->middleware('auth')->name('home.redirect');

// --- Modul Transaksi & Total Otomatis (WBS 5.2.2) ---
require __DIR__.'/billing.php';

// --- Modul pengelolaan & konfirmasi pesanan (WBS 5.2.1) ---
require __DIR__.'/admin.php';

// Customer
Route::middleware('auth')->group(function () {
    Route::get('/pesanan/buat', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/pesanan', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/pesanan/saya', [OrderController::class, 'myOrders'])->name('orders.index');
    Route::get('/pesanan/{order}', [OrderController::class, 'show'])->name('orders.show');
});

// Tujuan setelah login: Admin ke dashboard, Customer ke katalog
Route::get('/home', function () {
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('home.redirect');
 
require __DIR__.'/billing.php';

// Admin: Dashboard and Production Schedule Management
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');

        // Production Schedule Management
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
    });
