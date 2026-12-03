<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Tabel 3d SDD: production_schedules. */
class ProductionSchedule extends Model
{
    protected $table = 'production_schedules';
    protected $primaryKey = 'id_schedule';

    protected $fillable = ['production_date', 'max_quota', 'is_open', 'notes'];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'max_quota' => 'integer',
            'is_open' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'schedule_id', 'id_schedule');
    }
}
