<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel 3d SDD: production_schedules
 * Tidak ada kolom used_quota: kuota terpakai dihitung dari pesanan aktif
 * (SDD Bab 6.1): Qused(t) = jumlah total_quota_units pesanan berstatus
 * selain 'Dibatalkan' dan 'Ditolak' pada tanggal tersebut.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_schedules', function (Blueprint $table) {
            $table->id('id_schedule');
            $table->date('production_date')->unique();
            $table->integer('max_quota')->comment('Kapasitas maksimal harian dalam unit (1 unit = 1 toples kue kering)');
            $table->boolean('is_open')->default(true)->comment('1 = tersedia produksi, 0 = libur/tutup');
            $table->string('notes', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_schedules');
    }
};
