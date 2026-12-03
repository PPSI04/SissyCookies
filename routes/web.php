<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])
    ->name('home');

Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/variants/{variant}', [ProductController::class, 'showVariant'])
    ->name('variants.show');

// --- Autentikasi (laravel/ui) ---
Auth::routes();

// Tujuan setelah login (LoginController::$redirectTo = '/home'): admin → Transactions, customer → katalog.
Route::get('/home', function () {
    return auth()->user()->isAdmin()
        ? redirect()->route('admin.bills.index')
        : redirect()->route('home');
})->middleware('auth')->name('home.redirect');

// --- Modul Transaksi & Total Otomatis (WBS 5.2.2) ---
require __DIR__.'/billing.php';
