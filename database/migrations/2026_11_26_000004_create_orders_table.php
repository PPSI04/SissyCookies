<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel 3e SDD: orders
 * Tanggal siap pesanan = production_schedules.production_date lewat schedule_id.
 * Pesanan guest (WA/IG): user_id NULL, created_by = id Admin penginput,
 * guest_name & guest_phone diisi (divalidasi di aplikasi).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->string('order_code', 30)->unique();               // contoh: SC-20261112-001
            $table->foreignId('user_id')->nullable()
                ->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()
                ->constrained('users', 'id_user')->restrictOnDelete();
            $table->foreignId('schedule_id')
                ->constrained('production_schedules', 'id_schedule')->restrictOnDelete();
            $table->string('guest_name', 100)->nullable();
            $table->string('guest_phone', 20)->nullable();
            $table->text('guest_address')->nullable();
            $table->dateTime('order_date');
            $table->date('requested_date');                           // tanggal siap yang diminta (minimal H+2)
            $table->integer('total_quota_units')
                ->comment('Σ(quota_weight × quantity): dasar alokasi dan pelepasan kuota');
            $table->decimal('total_amount', 12, 2);
            $table->enum('order_status', [
                'Menunggu Konfirmasi', 'Dikonfirmasi', 'Diproduksi', 'Siap',
                'Selesai', 'Dibatalkan', 'Ditolak',
            ])->default('Menunggu Konfirmasi');
            $table->text('customer_notes')->nullable();
            $table->text('cancel_reject_reason')->nullable();
            $table->dateTime('completed_at')->nullable();             // acuan laporan penjualan (FR-07)
            $table->timestamps();

            // Indeks tambahan untuk daftar pesanan dan laporan (bukan bagian kamus data)
            $table->index('order_status');
            $table->index('completed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
