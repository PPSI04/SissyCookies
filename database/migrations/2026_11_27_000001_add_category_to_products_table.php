<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambah kolom kategori pada products untuk filter di UI-03
 * (All, Cookies, Brownies, Cake). Kolom ini belum ada di kamus data SDD Tabel 3b:
 * perbarui SDD (kamus data dan ERD) setelah migration ini digabung.
 * Nilai yang diizinkan didefinisikan di App\Models\Product::CATEGORIES (divalidasi di aplikasi),
 * sehingga kategori baru (mis. hampers) tidak butuh migration baru.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('category', 30)->default('cookies')->after('product_name')->index();
        });
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn('category');
        });
    }
};
