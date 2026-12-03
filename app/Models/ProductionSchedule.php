<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedule extends Model
{
    protected $primaryKey = 'id_schedule';

    protected $fillable = [
        'production_date',
        'max_quota',
        'is_open',
        'notes',
    ];

    protected $casts = [
        'production_date' => 'date',
        'is_open' => 'boolean',
    ];

    // Relasi: satu jadwal produksi bisa punya banyak pesanan
    public function orders()
    {
        return $this->hasMany(Order::class, 'schedule_id', 'id_schedule');
    }
}