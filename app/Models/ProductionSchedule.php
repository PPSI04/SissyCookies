<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Tabel 3d SDD: production_schedules.
 * Kuota terpakai dihitung dari pesanan aktif (bukan kolom di database).
 */
class ProductionSchedule extends Model
{
    protected $table = 'production_schedules';
    protected $primaryKey = 'id_schedule';

    protected $fillable = [
        'production_date',
        'max_quota',
        'is_open',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'production_date' => 'date',
            'max_quota'       => 'integer',
            'is_open'         => 'boolean',
        ];
    }

    // Relasi: satu jadwal produksi bisa punya banyak pesanan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'schedule_id', 'id_schedule');
    }

    /**
     * Qused(t): total unit kuota pesanan aktif (selain Dibatalkan/Ditolak) pada tanggal ini (SDD Bab 6.1).
     */
    public function usedQuota(?int $excludeOrderId = null): int
    {
        if ($excludeOrderId === null && array_key_exists('used_quota', $this->attributes)) {
            return (int) $this->attributes['used_quota'];
        }

        return (int) $this->orders()
            ->activeQuota()
            ->when($excludeOrderId, fn ($q) => $q->where('id_order', '!=', $excludeOrderId))
            ->sum('total_quota_units');
    }

    /**
     * Qrem(t) = Qmax(t) - Qused(t).
     */
    public function remainingQuota(?int $excludeOrderId = null): int
    {
        return max(0, (int) $this->max_quota - $this->usedQuota($excludeOrderId));
    }

    /**
     * Mengecek apakah jadwal buka dan cukup menampung sejumlah unit kuota.
     */
    public function canAccommodate(int $units, ?int $excludeOrderId = null): bool
    {
        return $this->is_open && $this->remainingQuota($excludeOrderId) >= $units;
    }
}
