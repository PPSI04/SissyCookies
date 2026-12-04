<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bill extends Model
{
    public const BELUM_LUNAS = 'Belum Lunas';
    public const LUNAS = 'Lunas';

    public const PAYMENT_LABELS = [
        self::BELUM_LUNAS => 'Unpaid',
        self::LUNAS => 'Paid',
    ];

    protected $table = 'bills';
    protected $primaryKey = 'id_bill';

    protected $fillable = [
        'order_id',
        'bill_number',
        'issued_at',
        'total_bill',
        'payment_status',
        'verified_by',
        'paid_at',
        'payment_notes',
    ];

    protected $casts = [
        'issued_at' => 'datetime',
        'paid_at' => 'datetime',
        'total_bill' => 'decimal:2',
    ];

    public function order(): BelongsTo
    {
        return $this->belongsTo('App\\Models\\Order', 'order_id', 'id_order');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id_user');
    }

    public function isPaid(): bool
    {
        return $this->payment_status === self::LUNAS;
    }

    public function getPaymentLabelAttribute(): string
    {
        return self::PAYMENT_LABELS[$this->payment_status] ?? $this->payment_status;
    }

    /** Tautan WhatsApp (wa.me) berisi tagihan; pengiriman tetap manual oleh Admin. */
    public function getWhatsappUrlAttribute(): ?string
    {
        $phone = preg_replace('/\D+/', '', (string) $this->order->customer_phone);
        if ($phone === '') {
            return null;
        }
        if (str_starts_with($phone, '0')) {
            $phone = '62' . substr($phone, 1);
        }

        $text = "Halo {$this->order->customer_name}, berikut tagihan pesanan Anda di Sissy Cookies.\n"
            . "No. Tagihan: {$this->bill_number}\n"
            . "Kode Pesanan: {$this->order->order_code}\n"
            . 'Total: Rp' . number_format((float) $this->total_bill, 0, ',', '.') . "\n"
            . 'Silakan transfer lalu kirim bukti pembayaran melalui WhatsApp. Terima kasih.';

        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($text);
    }
}
