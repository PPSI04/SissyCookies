<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    // Tabel ini tidak punya kolom created_at/updated_at (sesuai kamus data)
    public $timestamps = false;

    protected $primaryKey = 'id_order_item';

    protected $fillable = [
        'order_id',
        'variant_id',
        'quantity',
        'unit_price',
        'quota_weight',
        'subtotal',
        'item_notes',
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'subtotal' => 'decimal:2',
    ];

    // Relasi: item ini milik satu pesanan
    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'id_order');
    }

    // Relasi: item ini merujuk ke satu varian produk
    public function variant()
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id', 'id_variant');
    }
}
