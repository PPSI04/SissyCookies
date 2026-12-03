<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabel 3f SDD: order_items (tanpa created_at/updated_at). */
class OrderItem extends Model
{
    public $timestamps = false;

    protected $table = 'order_items';
    protected $primaryKey = 'id_order_item';

    protected $fillable = [
        'order_id', 'variant_id', 'quantity', 'unit_price', 'quota_weight', 'subtotal', 'item_notes',
    ];

    protected function casts(): array
    {
        return [
            'unit_price' => 'decimal:2',
            'subtotal'   => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'id_order');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'variant_id', 'id_variant');
    }
}
