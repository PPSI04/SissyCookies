<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Modul informasi produk & stok (5.1.2): halaman publik
Route::get('/', [ProductController::class, 'index'])->name('home');
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');
Route::get('/variants/{variant}', [ProductController::class, 'showVariant'])->name('variants.show');
Route::get('/register', [ProductController::class, 'register'])->name('register');
Route::get('/login', [ProductController::class, 'login'])->name('login');

// Modul login & hak akses
Auth::routes();

// Tujuan setelah login: Admin ke dashboard, Customer ke katalog
Route::get('/home', function () {
    return Auth::user()->role === 'admin'
        ? redirect()->route('admin.dashboard')
        : redirect()->route('home');
})->middleware('auth')->name('home.redirect');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('dashboard');
});
