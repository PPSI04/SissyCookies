<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Tabel 3g SDD: bills. Logika verifikasi pembayaran ada di modul 5.2.2 (bukan modul ini). */
class Bill extends Model
{
    protected $table = 'bills';
    protected $primaryKey = 'id_bill';

    protected $fillable = [
        'order_id', 'bill_number', 'issued_at', 'total_bill',
        'payment_status', 'verified_by', 'paid_at', 'payment_notes',
    ];

    protected function casts(): array
    {
        return [
            'issued_at'  => 'datetime',
            'paid_at'    => 'datetime',
            'total_bill' => 'decimal:2',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class, 'order_id', 'id_order');
    }
}
