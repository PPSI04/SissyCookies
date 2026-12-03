<?php

use App\Http\Controllers\BillController;
use Illuminate\Support\Facades\Route;

// Modul Transaksi & Total Otomatis (WBS 5.2.2) — FR-06, FR-07, UC-09, UC-12.
// Memakai alias middleware `role` dari RoleMiddleware (branch feature/auth, sudah di develop).

// Customer: UI-12 (Order Bill)
Route::middleware('auth')->group(function () {
    Route::get('/orders/{order}/bill', [BillController::class, 'showForCustomer'])
        ->name('customer.bills.show');
});

// Admin: UI-10 (Transactions) dan UI-12 (Payment Verification)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/transactions', [BillController::class, 'index'])->name('bills.index');
    Route::get('/bills/{bill}', [BillController::class, 'show'])->name('bills.show');
    Route::patch('/bills/{bill}/payment', [BillController::class, 'updatePayment'])->name('bills.payment');
    Route::post('/bills/{bill}/complete', [BillController::class, 'complete'])->name('bills.complete');
});
