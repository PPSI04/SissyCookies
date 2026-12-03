<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'id_product';

    protected $fillable = [
        'product_name',
        'description',
        'image_url',
        'availability_status',
    ];

    // Relasi: satu produk bisa punya banyak varian
    public function variants()
    {
        return $this->hasMany(ProductVariant::class, 'product_id', 'id_product');
    }
}