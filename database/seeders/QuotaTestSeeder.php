<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\ProductionSchedule;
use Illuminate\Database\Seeder;

class QuotaTestSeeder extends Seeder
{
    public function run(): void
    {
        $dateWithOrders = now()->addDays(3)->toDateString();
        $emptyDate      = now()->addDays(4)->toDateString();

        $scheduleA = ProductionSchedule::firstOrCreate(
            ['production_date' => $dateWithOrders],
            [
                'max_quota' => 50,
                'is_open'   => true,
                'notes'     => 'Stub: ada 3 pesanan uji',
            ]
        );

        ProductionSchedule::firstOrCreate(
            ['production_date' => $emptyDate],
            [
                'max_quota' => 30,
                'is_open'   => true,
                'notes'     => 'Stub: jadwal kosong (tes hapus)',
            ]
        );

        $dummyOrders = [
            [
                'order_code'        => 'SC-TEST-001',
                'order_status'      => 'Dikonfirmasi',
                'total_quota_units' => 20, // dihitung terpakai
            ],
            [
                'order_code'        => 'SC-TEST-002',
                'order_status'      => 'Menunggu Konfirmasi',
                'total_quota_units' => 10, // dihitung terpakai
            ],
            [
                'order_code'        => 'SC-TEST-003',
                'order_status'      => 'Dibatalkan',
                'total_quota_units' => 15, // TIDAK dihitung terpakai
            ],
        ];

        foreach ($dummyOrders as $item) {
            Order::firstOrCreate(
                ['order_code' => $item['order_code']],
                [
                    'schedule_id'       => $scheduleA->id_schedule,
                    'guest_name'        => 'Pelanggan Uji',
                    'guest_phone'       => '081200000000',
                    'order_date'        => now(),
                    'requested_date'    => $dateWithOrders,
                    'total_quota_units' => $item['total_quota_units'],
                    'total_amount'      => $item['total_quota_units'] * 65000,
                    'order_status'      => $item['order_status'],
                ]
            );
        }
    }
}