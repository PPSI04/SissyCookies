<?php

namespace App\Services;

use App\Models\Order;
use App\Models\ProductionSchedule;
use Carbon\Carbon;

class ScheduleService
{
    protected int $leadTimeDays = 2;

    public function getRemainingQuota(ProductionSchedule $schedule): int
    {
        $used = Order::where('schedule_id', $schedule->id_schedule)
            ->whereNotIn('order_status', ['Dibatalkan', 'Ditolak'])
            ->sum('total_quota_units');

        return $schedule->max_quota - $used;
    }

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

    /**
     * SDD Bab 6.1 / UC-04: cek tanggal yang diminta Customer dulu;
     * kalau kuotanya tidak cukup, cari tanggal alternatif terdekat SETELAHNYA.
     */
    public function resolveReadyDate(Carbon $requestedDate, int $requiredQuota): ?ProductionSchedule
    {
        $requested = ProductionSchedule::where('production_date', $requestedDate->toDateString())
            ->where('is_open', true)
            ->first();

        if ($requested && $this->getRemainingQuota($requested) >= $requiredQuota) {
            return $requested;
        }

        $alternatives = ProductionSchedule::where('production_date', '>', $requestedDate->toDateString())
            ->where('is_open', true)
            ->orderBy('production_date')
            ->get();

        foreach ($alternatives as $alt) {
            if ($this->getRemainingQuota($alt) >= $requiredQuota) {
                return $alt;
            }
        }

        return null;
    }
}