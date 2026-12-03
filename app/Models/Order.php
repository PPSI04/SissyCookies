<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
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

    // Supaya Laravel pakai id_order saat route model binding (bukan 'id')
    public function getRouteKeyName()
    {
        return 'id_order';
    }

    // Relasi-relasi
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id_user');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by', 'id_user');
    }

    public function schedule()
    {
        return $this->belongsTo(ProductionSchedule::class, 'schedule_id', 'id_schedule');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'id_order');
    }
}