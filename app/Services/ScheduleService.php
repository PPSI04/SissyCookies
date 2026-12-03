<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductionSchedule;
use Carbon\Carbon;

class ScheduleService
{
    // Lead time minimal produksi (H+2), sesuai SDD Bab 6.1
    protected int $leadTimeDays = 2;

    /**
     * Hitung sisa kuota (dalam unit) pada satu jadwal produksi.
     * Qused(t) = jumlah total_quota_units pesanan yang statusnya
     * BUKAN 'Dibatalkan' atau 'Ditolak' pada tanggal itu.
     */
    public function getRemainingQuota(ProductionSchedule $schedule): int
    {
        $used = Order::where('schedule_id', $schedule->id_schedule)
            ->whereNotIn('order_status', ['Dibatalkan', 'Ditolak'])
            ->sum('total_quota_units');

        return $schedule->max_quota - $used;
    }

    /**
     * Cari jadwal produksi paling cepat yang sisa kuotanya cukup
     * untuk menampung pesanan sebesar $requiredQuota (dalam unit).
     * Mengembalikan null kalau tidak ada jadwal yang cukup (admin perlu buka jadwal baru).
     */
    public function findAvailableSchedule(int $requiredQuota): ?ProductionSchedule
    {
        $earliestDate = Carbon::today()->addDays($this->leadTimeDays);

        $schedules = ProductionSchedule::where('production_date', '>=', $earliestDate)
            ->where('is_open', true)
            ->orderBy('production_date')
            ->get();

        foreach ($schedules as $schedule) {
            if ($this->getRemainingQuota($schedule) >= $requiredQuota) {
                return $schedule;
            }
        }

        return null;
    }
}