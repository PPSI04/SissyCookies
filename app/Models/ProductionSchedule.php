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

    protected $casts = [
        'production_date' => 'date',
        'max_quota'       => 'integer',
        'is_open'         => 'boolean',
    ];

    // Relasi: satu jadwal produksi bisa punya banyak pesanan
    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'schedule_id', 'id_schedule');
    }

    /** Jumlah unit kuota yang sedang dipakai oleh pesanan aktif pada tanggal ini. */
    public function usedQuota(): int
    {
        if (array_key_exists('used_quota', $this->attributes)) {
            return (int) $this->attributes['used_quota'];
        }

        return (int) $this->orders()->activeQuota()->sum('total_quota_units');
    }

    /** Sisa kuota produksi yang masih tersedia. */
    public function remainingQuota(): int
    {
        return max(0, (int) $this->max_quota - $this->usedQuota());
    }

    /** Mengecek apakah jadwal buka dan cukup menampung sejumlah unit kuota. */
    public function canAccommodate(int $units): bool
    {
        return $this->is_open && $this->remainingQuota() >= $units;
    }
}
