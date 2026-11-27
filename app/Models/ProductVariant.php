<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabel 3c SDD: product_variants. */
class ProductVariant extends Model
{
    protected $table = 'product_variants';
    protected $primaryKey = 'id_variant';

    protected $fillable = ['product_id', 'variant_name', 'price', 'is_available', 'quota_weight'];

    protected function casts(): array
    {
        return [
            'price'        => 'decimal:2',
            'is_available' => 'boolean',
            'quota_weight' => 'integer',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'product_id', 'id_product');
    }
}
