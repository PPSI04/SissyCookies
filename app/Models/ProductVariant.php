<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductVariant extends Model
{
    protected $primaryKey = 'id_variant';

    protected $fillable = [
        'product_id',
        'variant_name',
        'price',
        'is_available',
        'quota_weight',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_available' => 'boolean',
    ];

    // Relasi: satu varian dimiliki satu produk
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id_product');
    }
}