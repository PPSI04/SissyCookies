<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Tabel 3c SDD: product_variants */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id('id_variant');
            $table->foreignId('product_id')
                ->constrained('products', 'id_product')
                ->cascadeOnDelete();                                 // varian ikut terhapus bila produk dihapus
            $table->string('variant_name', 100);
            $table->decimal('price', 12, 2);                         // harga satuan (Rupiah)
            $table->boolean('is_available')->default(true);
            $table->integer('quota_weight')->default(1)
                ->comment('Bobot kuota per kemasan: toples/dus=1, hampers isi 2/3/4 = 2/3/4');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};
