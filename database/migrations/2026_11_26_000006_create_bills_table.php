<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabel 3g SDD: bills (relasi 1:1 dengan orders lewat order_id unik) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id('id_bill');
            $table->foreignId('order_id')->unique()
                ->constrained('orders', 'id_order')->cascadeOnDelete();
            $table->string('bill_number', 30)->unique();              // contoh: INV-20261112-001
            $table->dateTime('issued_at');
            $table->decimal('total_bill', 12, 2);
            $table->enum('payment_status', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->foreignId('verified_by')->nullable()
                ->constrained('users', 'id_user')->restrictOnDelete(); // Admin yang memeriksa bukti WA
            $table->dateTime('paid_at')->nullable();
            $table->string('payment_notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
