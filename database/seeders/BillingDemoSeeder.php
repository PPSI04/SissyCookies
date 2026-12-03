<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\ProductionSchedule;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\BillingService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * DATA CONTOH modul Transaksi & Total Otomatis (hanya untuk pengembangan lokal).
 * Pesanan pertama mengikuti simulasi SDD Tabel 4 (total Rp545.000). Aman dijalankan berulang.
 */
class BillingDemoSeeder extends Seeder
{
    public function run(BillingService $billing): void
    {
        $admin = User::where('role', 'admin')->first();
        if (! $admin || ProductVariant::count() === 0) {
            $this->command?->warn('Admin atau data produk belum ada. Jalankan DatabaseSeeder lebih dulu.');
            return;
        }

        $customer = User::updateOrCreate(
            ['email' => 'nadia@sissycookies.test'],
            [
                'name' => 'Nadia Putri',
                'phone' => '081234567890',
                'address' => 'Jl. Contoh No. 1, Tangerang',
                'password' => Hash::make('password'),
                'role' => 'customer',
            ]
        );

        $scheduleA = $this->schedule(3);
        $scheduleB = $this->schedule(4);

        // Simulasi SDD: 3 Choco Stick + 2 Chunky Choco + 1 Hamper 3 jars = Rp545.000, 8 unit kuota
        $sdd = [['Choco Stick', 3], ['Chunky Choco', 2], ['Hamper - 3 jars', 1]];

        $a = $this->makeOrder($billing, 'SC-DEMO-001', $customer, $scheduleA, $sdd, Order::MENUNGGU_KONFIRMASI);

        $b = $this->makeOrder($billing, 'SC-DEMO-002', $customer, $scheduleB, [['Original Brownies', 2]], Order::SIAP);
        if ($b && ! $b->bill->isPaid()) {
            $billing->updatePaymentStatus($b->bill, $admin, 'Lunas', 'Transfer BCA diterima (demo)');
        }

        $c = $this->makeOrder($billing, 'SC-DEMO-003', $customer, $scheduleB, [['Nastar', 1]], Order::SIAP);
        if ($c && $c->order_status !== Order::SELESAI) {
            $billing->updatePaymentStatus($c->bill, $admin, 'Lunas', 'Transfer diterima (demo)');
            $billing->completeOrder($c->bill);
        }

        $this->command?->info('Demo: login customer nadia@sissycookies.test / password');
        $this->command?->info('Demo: bill customer  → /orders/SC-DEMO-001/bill');
        $this->command?->info('Demo: admin          → /admin/transactions');
    }

    private function schedule(int $daysAhead): ProductionSchedule
    {
        return ProductionSchedule::firstOrCreate(
            ['production_date' => now()->addDays($daysAhead)->toDateString()],
            ['max_quota' => 15, 'is_open' => true]
        );
    }

    /** @param array<int, array{0:string,1:int}> $lines  [[nama varian, qty], ...] */
    private function makeOrder(BillingService $billing, string $code, User $customer, ProductionSchedule $schedule, array $lines, string $status): ?Order
    {
        if ($existing = Order::with('bill')->where('order_code', $code)->first()) {
            return $existing;
        }

        $cart = [];
        foreach ($lines as [$name, $qty]) {
            $variant = ProductVariant::where('variant_name', $name)->first();
            if (! $variant) {
                $this->command?->warn("Varian '{$name}' tidak ditemukan, pesanan {$code} dilewati.");
                return null;
            }
            $cart[] = ['variant_id' => $variant->id_variant, 'quantity' => $qty];
        }

        return DB::transaction(function () use ($billing, $code, $customer, $schedule, $cart, $status) {
            $built = $billing->buildLines($cart);

            $order = Order::create([
                'order_code' => $code,
                'user_id' => $customer->getKey(),
                'schedule_id' => $schedule->getKey(),
                'order_date' => now(),
                'requested_date' => $schedule->production_date,
                'total_quota_units' => $built['quota_units'],
                'total_amount' => $built['total'],
                'order_status' => $status,
            ]);
            $order->items()->createMany($built['lines']);
            $billing->issueBill($order);

            return $order->load('bill');
        });
    }
}
