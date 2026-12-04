<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\ProductionSchedule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Modul pengelolaan & konfirmasi pesanan (WBS 5.2.1) — FR-05, UC-08, UI-09.
 */
class AdminOrderController extends Controller
{
    /** UI-09: daftar pesanan masuk (filter status + pencarian). */
    public function index(Request $request): View
    {
        $status = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $orders = Order::with(['user', 'schedule'])
            ->when(in_array($status, Order::STATUSES, true), fn ($q) => $q->where('order_status', $status))
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('order_code', 'like', "%{$search}%")
                        ->orWhere('guest_name', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('order_date')
            ->paginate(10)
            ->withQueryString();

        $counts = Order::selectRaw('order_status, COUNT(*) as total')
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        return view('admin.orders.index', [
            'orders'   => $orders,
            'counts'   => $counts,
            'statuses' => Order::STATUSES,
            'status'   => $status,
            'search'   => $search,
        ]);
    }

    /** UI-09: detail pesanan + aksi admin. */
    public function show(Order $order): View
    {
        $order->load(['user', 'creator', 'schedule', 'items.variant.product', 'bill']);

        $schedules = collect();
        if ($order->canReschedule()) {
            // Kuota terpakai per tanggal dihitung sekali (tanpa N+1), pesanan ini tidak dihitung dua kali.
            $schedules = ProductionSchedule::query()
                ->where('is_open', true)
                ->whereDate('production_date', '>=', today())
                ->withSum(['orders as used_quota' => fn ($q) => $q->whereNotIn('order_status', Order::INACTIVE_STATUSES)],
                    'total_quota_units')
                ->orderBy('production_date')
                ->get()
                ->each(function ($s) use ($order) {
                    $used = (int) $s->used_quota;
                    if ($s->id_schedule === $order->schedule_id) {
                        $used -= $order->total_quota_units;
                    }
                    $s->remaining = $s->max_quota - $used;
                });
        }

        return view('admin.orders.show', compact('order', 'schedules'));
    }

    /** Maju satu langkah: Dikonfirmasi -> Diproduksi -> Siap -> Selesai. */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:' . implode(',', array_values(Order::FLOW))],
        ]);

        DB::transaction(function () use ($order, $data) {
            $locked = Order::lockForUpdate()->findOrFail($order->id_order);

            if ($locked->nextStatus() !== $data['status']) {
                throw ValidationException::withMessages([
                    'status' => "Order {$locked->order_code} is \"{$locked->order_status}\" and cannot move to \"{$data['status']}\".",
                ]);
            }

            $locked->order_status = $data['status'];
            if ($data['status'] === 'Selesai') {
                $locked->completed_at = now();   // acuan laporan penjualan (FR-07)
            }
            $locked->save();
        });

        return back()->with('success', "Order status updated to \"{$data['status']}\".");
    }

    /** Tolak pesanan (alasan wajib, BR-05). Kuota otomatis kembali (BR-04). */
    public function reject(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'cancel_reject_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'cancel_reject_reason.required' => 'Please write the reason for rejecting this order.',
            'cancel_reject_reason.min'      => 'The reason is too short (minimum 5 characters).',
        ]);

        DB::transaction(function () use ($order, $data) {
            $locked = Order::lockForUpdate()->findOrFail($order->id_order);

            if ($locked->order_status !== 'Menunggu Konfirmasi') {
                throw ValidationException::withMessages([
                    'cancel_reject_reason' => 'Only orders awaiting confirmation can be rejected.',
                ]);
            }

            $locked->order_status = 'Ditolak';
            $locked->cancel_reject_reason = $data['cancel_reject_reason'];
            $locked->save();
        });

        return back()->with('success', 'Order rejected. Its production quota has been released.');
    }

    /** UC-08: ubah tanggal siap; cek Qrem(t_baru) >= q_order dalam satu transaksi. */
    public function reschedule(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'schedule_id' => ['required', 'integer', 'exists:production_schedules,id_schedule'],
        ]);

        DB::transaction(function () use ($order, $data) {
            $locked = Order::lockForUpdate()->findOrFail($order->id_order);

            if (!$locked->canReschedule()) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'The ready date can no longer be changed because production has started.',
                ]);
            }

            $schedule = ProductionSchedule::lockForUpdate()->findOrFail($data['schedule_id']);

            if (!$schedule->is_open || $schedule->production_date->lt(today())) {
                throw ValidationException::withMessages([
                    'schedule_id' => 'That date is closed or already past.',
                ]);
            }

            $remaining = $schedule->remainingQuota($locked->id_order);
            if ($remaining < $locked->total_quota_units) {
                throw ValidationException::withMessages([
                    'schedule_id' => "Not enough quota on {$schedule->production_date->format('d M Y')}: "
                        . "{$remaining} unit(s) left, this order needs {$locked->total_quota_units}.",
                ]);
            }

            $locked->schedule_id = $schedule->id_schedule;
            $locked->save();
        });

        return back()->with('success', 'Ready date updated.');
    }
}
