<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ProductionSchedule;
use App\Models\ProductVariant;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** DATA CONTOH untuk menguji modul 5.2.1 (bukan data asli). Aman dijalankan berulang. */
class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $variants = ProductVariant::where('is_available', true)->take(3)->get();
        if ($variants->count() < 3) {
            return;   // jalankan ProductSeeder dulu
        }

        $admin = User::where('role', 'admin')->first();
        $customer = User::updateOrCreate(
            ['email' => 'customer@sissycookies.test'],
            ['name' => 'Customer Contoh', 'phone' => '081311112222', 'address' => 'Jl. Contoh No. 1, Tangerang',
             'password' => Hash::make('password'), 'role' => 'customer']
        );

        // Jadwal 7 hari ke depan, kuota 15 unit/hari.
        $schedules = [];
        for ($i = 2; $i <= 8; $i++) {
            $schedules[] = ProductionSchedule::updateOrCreate(
                ['production_date' => today()->addDays($i)->toDateString()],
                ['max_quota' => 15, 'is_open' => true]
            );
        }

        $samples = [
            ['status' => 'Menunggu Konfirmasi', 'guest' => false, 'day' => 0],
            ['status' => 'Menunggu Konfirmasi', 'guest' => true,  'day' => 1],
            ['status' => 'Dikonfirmasi',        'guest' => false, 'day' => 1],
            ['status' => 'Diproduksi',          'guest' => false, 'day' => 2],
            ['status' => 'Ditolak',             'guest' => false, 'day' => 0],
        ];

        foreach ($samples as $n => $s) {
            $code = 'SC-SEED-' . str_pad((string) ($n + 1), 3, '0', STR_PAD_LEFT);
            if (Order::where('order_code', $code)->exists()) {
                continue;
            }

            $schedule = $schedules[$s['day']];
            $lines = [[$variants[0], 3], [$variants[1], 2]];
            $quota = collect($lines)->sum(fn ($l) => $l[0]->quota_weight * $l[1]);
            $total = collect($lines)->sum(fn ($l) => $l[0]->price * $l[1]);

            $order = Order::create([
                'order_code'        => $code,
                'user_id'           => $s['guest'] ? null : $customer->id_user,
                'created_by'        => $s['guest'] ? $admin?->id_user : null,
                'schedule_id'       => $schedule->id_schedule,
                'guest_name'        => $s['guest'] ? 'Bu Rina (WhatsApp)' : null,
                'guest_phone'       => $s['guest'] ? '081299998888' : null,
                'guest_address'     => $s['guest'] ? 'Jl. Melati 5, Tangerang Selatan' : null,
                'order_date'        => now()->subHours($n + 1),
                'requested_date'    => $schedule->production_date,
                'total_quota_units' => $quota,
                'total_amount'      => $total,
                'order_status'      => $s['status'],
                'cancel_reject_reason' => $s['status'] === 'Ditolak' ? 'Kitchen is fully booked for this date.' : null,
            ]);

            foreach ($lines as [$variant, $qty]) {
                OrderItem::create([
                    'order_id'     => $order->id_order,
                    'variant_id'   => $variant->id_variant,
                    'quantity'     => $qty,
                    'unit_price'   => $variant->price,
                    'quota_weight' => $variant->quota_weight,
                    'subtotal'     => $variant->price * $qty,
                ]);
            }
        }
    }
}
