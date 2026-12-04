<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    public const MENUNGGU_KONFIRMASI = 'Menunggu Konfirmasi';
    public const DIKONFIRMASI = 'Dikonfirmasi';
    public const DIPRODUKSI = 'Diproduksi';
    public const SIAP = 'Siap';
    public const SELESAI = 'Selesai';
    public const DIBATALKAN = 'Dibatalkan';
    public const DITOLAK = 'Ditolak';

    /** Label tampilan (antarmuka berbahasa Inggris, NFR-05). */
    public const STATUS_LABELS = [
        self::MENUNGGU_KONFIRMASI => 'Pending Confirmation',
        self::DIKONFIRMASI => 'Confirmed',
        self::DIPRODUKSI => 'In Production',
        self::SIAP => 'Ready',
        self::SELESAI => 'Completed',
        self::DIBATALKAN => 'Cancelled',
        self::DITOLAK => 'Rejected',
    ];

    protected $table = 'orders';
    protected $primaryKey = 'id_order';

    protected $fillable = [
        'order_code',
        'user_id',
        'created_by',
        'schedule_id',
        'guest_name',
        'guest_phone',
        'guest_address',
        'order_date',
        'requested_date',
        'total_quota_units',
        'total_amount',
        'order_status',
        'customer_notes',
        'cancel_reject_reason',
        'completed_at',
    ];

    protected $casts = [
        'order_date' => 'datetime',
        'requested_date' => 'date',
        'completed_at' => 'datetime',
        'total_amount' => 'decimal:2',
    ];

    /** URL pelanggan memakai order_code (mis. SC-20261112-001). */
    public function getRouteKeyName(): string
    {
        return 'order_code';
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo('App\\Models\\ProductionSchedule', 'schedule_id', 'id_schedule');
    }

    public function items(): HasMany
    {
        return $this->hasMany('App\\Models\\OrderItem', 'order_id', 'id_order');
    }

    public function bill(): HasOne
    {
        return $this->hasOne(Bill::class, 'order_id', 'id_order');
    }

    public function getCustomerNameAttribute(): string
    {
        return $this->customer?->name ?? $this->guest_name ?? '-';
    }

    public function getCustomerPhoneAttribute(): ?string
    {
        return $this->customer?->phone ?? $this->guest_phone;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABELS[$this->order_status] ?? $this->order_status;
    }

    /** Transaksi valid laporan (BR-08): status Selesai dalam periode. */
    public function scopeValidSales(Builder $q, $start, $end): Builder
    {
        return $q->where('order_status', self::SELESAI)
            ->whereBetween('completed_at', [$start, $end]);
    }
}
