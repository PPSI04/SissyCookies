<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabel 3f SDD: order_items (tanpa created_at/updated_at sesuai kamus data) */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id('id_order_item');
            $table->foreignId('order_id')
                ->constrained('orders', 'id_order')->cascadeOnDelete();
            $table->foreignId('variant_id')
                ->constrained('product_variants', 'id_variant')->restrictOnDelete();
            $table->integer('quantity');
            $table->decimal('unit_price', 12, 2);                     // harga saat transaksi dibuat (snapshot)
            $table->integer('quota_weight');                          // bobot kuota saat transaksi dibuat (snapshot)
            $table->decimal('subtotal', 12, 2);                       // quantity * unit_price
            $table->string('item_notes', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
