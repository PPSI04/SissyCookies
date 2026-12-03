<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Order;
use App\Models\ProductVariant;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

/**
 * Modul Transaksi & Total Otomatis (FR-06, FR-07, UC-09, UC-12; WBS 5.2.2).
 *
 * Rumus (SDD Bab 6.2):  Subtotal_i = q_i * p_i ;  B_total = SUM(q_i * p_i)
 * Bobot kuota (w_i) hanya memengaruhi kuota, TIDAK memengaruhi harga tagihan.
 */
class BillingService
{
    /* ------------------------------------------------------------------
     |  1. Perhitungan total otomatis (murni, tanpa akses database)
     * -----------------------------------------------------------------*/

    /**
     * @param  array<int, array{quantity:int|string, unit_price:int|float|string}>  $lines
     */
    public static function sumLines(array $lines): float
    {
        $total = 0.0;
        foreach ($lines as $line) {
            $total += self::subtotal((int) $line['quantity'], (float) $line['unit_price']);
        }

        return round($total, 2);
    }

    public static function subtotal(int $quantity, float $unitPrice): float
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException('Quantity must be at least 1.');
        }

        return round($quantity * $unitPrice, 2);
    }

    /**
     * Membentuk baris order_items dari keranjang: harga & bobot kuota diambil dari
     * data varian SAAT INI lalu disimpan sebagai snapshot (harga tidak berubah
     * walaupun Admin mengubah harga varian di kemudian hari).
     *
     * @param  array<int, array{variant_id:int, quantity:int, item_notes?:string|null}>  $cart
     * @return array{lines: array<int, array<string,mixed>>, total: float, quota_units: int}
     */
    public function buildLines(array $cart): array
    {
        if ($cart === []) {
            throw new InvalidArgumentException('Cart is empty.');
        }

        $variants = ProductVariant::with('product')
            ->whereIn('id_variant', array_column($cart, 'variant_id'))
            ->get()
            ->keyBy('id_variant');

        $lines = [];
        $quotaUnits = 0;

        foreach ($cart as $row) {
            $variant = $variants->get($row['variant_id']);

            if (! $variant || ! $variant->is_available || $variant->product?->availability_status !== 'available') {
                throw new InvalidArgumentException('One of the selected variants is not available.');
            }

            $qty = (int) $row['quantity'];
            $lines[] = [
                'variant_id' => $variant->id_variant,
                'quantity' => $qty,
                'unit_price' => (float) $variant->price,
                'quota_weight' => (int) $variant->quota_weight,
                'subtotal' => self::subtotal($qty, (float) $variant->price),
                'item_notes' => $row['item_notes'] ?? null,
            ];
            $quotaUnits += (int) $variant->quota_weight * $qty; // q_order = SUM(w_i * q_i)
        }

        return [
            'lines' => $lines,
            'total' => self::sumLines($lines),
            'quota_units' => $quotaUnits,
        ];
    }

    /* ------------------------------------------------------------------
     |  2. Penerbitan tagihan otomatis (dipanggil OrderController)
     * -----------------------------------------------------------------*/

    /**
     * Terbitkan tagihan untuk pesanan yang baru disimpan. Panggil di DALAM
     * transaksi yang sama dengan penyimpanan order + order_items + alokasi kuota.
     * Idempoten: bila tagihan sudah ada, tagihan itu yang dikembalikan.
     */
    public function issueBill(Order $order): Bill
    {
        return DB::transaction(function () use ($order) {
            if ($existing = $order->bill()->first()) {
                return $existing;
            }

            $total = self::sumLines(
                $order->items()->get(['quantity', 'unit_price'])->toArray()
            );

            $order->update(['total_amount' => $total]);

            return Bill::create([
                'order_id' => $order->id_order,
                'bill_number' => $this->nextBillNumber(),
                'issued_at' => now(),
                'total_bill' => $total,
                'payment_status' => Bill::BELUM_LUNAS,
            ]);
        });
    }

    /** Format INV-YYYYMMDD-NNN, urutan reset tiap hari. */
    private function nextBillNumber(): string
    {
        $prefix = 'INV-' . now()->format('Ymd') . '-';

        $last = Bill::where('bill_number', 'like', $prefix . '%')
            ->lockForUpdate()
            ->orderByDesc('bill_number')
            ->value('bill_number');

        $seq = $last ? ((int) substr($last, -3)) + 1 : 1;

        return $prefix . str_pad((string) $seq, 3, '0', STR_PAD_LEFT);
    }

    /* ------------------------------------------------------------------
     |  3. Verifikasi pembayaran manual oleh Admin (UC-12)
     * -----------------------------------------------------------------*/

    /**
     * Bukti transfer diperiksa Admin di luar sistem (via WhatsApp); sistem
     * hanya mencatat hasil verifikasinya.
     */
    public function updatePaymentStatus(Bill $bill, User $admin, string $status, ?string $notes = null): Bill
    {
        return DB::transaction(function () use ($bill, $admin, $status, $notes) {
            $bill = Bill::with('order')->lockForUpdate()->findOrFail($bill->id_bill);
            $order = $bill->order;

            if (in_array($order->order_status, [Order::DIBATALKAN, Order::DITOLAK], true)) {
                throw new DomainException('Payment cannot be updated for a cancelled or rejected order.');
            }
            if ($order->order_status === Order::SELESAI) {
                throw new DomainException('This order is already completed; its payment status is locked.');
            }

            if ($status === Bill::LUNAS) {
                $bill->fill([
                    'payment_status' => Bill::LUNAS,
                    'verified_by' => $admin->getKey(),
                    'paid_at' => now(),
                    'payment_notes' => $notes,
                ]);
            } else {
                $bill->fill([
                    'payment_status' => Bill::BELUM_LUNAS,
                    'verified_by' => null,
                    'paid_at' => null,
                    'payment_notes' => $notes,
                ]);
            }
            $bill->save();

            return $bill;
        });
    }

    /* ------------------------------------------------------------------
     |  4. Pencatatan transaksi penjualan (UC-09 / FR-07)
     * -----------------------------------------------------------------*/

    /**
     * Pesanan wajib berstatus "Siap" dan "Lunas" sebelum diserahkan. Saat status
     * menjadi "Selesai", completed_at diisi dan pesanan otomatis masuk laporan
     * penjualan (lihat Order::scopeValidSales).
     */
    public function completeOrder(Bill $bill): Order
    {
        return DB::transaction(function () use ($bill) {
            $bill = Bill::with('order')->lockForUpdate()->findOrFail($bill->id_bill);
            $order = $bill->order;

            if (! $bill->isPaid()) {
                throw new DomainException('The bill must be Paid before the order can be completed.');
            }
            if ($order->order_status !== Order::SIAP) {
                throw new DomainException('Only orders with status Ready can be marked as Completed.');
            }

            $order->update([
                'order_status' => Order::SELESAI,
                'completed_at' => now(),
            ]);

            return $order;
        });
    }
}
