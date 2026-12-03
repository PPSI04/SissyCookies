<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tabel 3e SDD: orders.
 */
class Order extends Model
{
    /** Status pesanan yang tidak lagi memakai kuota produksi (SDD Bab 6.1). */
    public const RELEASED_STATUSES = ['Dibatalkan', 'Ditolak'];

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
        'order_date'        => 'datetime',
        'requested_date'    => 'date',
        'total_quota_units' => 'integer',
        'total_amount'      => 'decimal:2',
        'completed_at'      => 'datetime',
    ];

    // Supaya Laravel pakai id_order saat route model binding (bukan 'id')
    public function getRouteKeyName()
    {
        return 'id_order';
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function schedule(): BelongsTo
    {
        return $this->belongsTo(ProductionSchedule::class, 'schedule_id', 'id_schedule');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id_order');
    }

    /** Pesanan aktif yang menghitung pemakaian kuota produksi. */
    public function scopeActiveQuota(Builder $query): Builder
    {
        return $query->whereNotIn('order_status', self::RELEASED_STATUSES);
    }
}