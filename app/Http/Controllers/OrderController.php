<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\ScheduleService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function __construct(protected ScheduleService $scheduleService)
    {
    }

    // Halaman form bikin pesanan (UI-05)
    public function create()
    {
        $variants = ProductVariant::where('is_available', true)->get();

        return view('orders.create', compact('variants'));
    }

    // Proses simpan pesanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'exists:product_variants,id_variant'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'customer_notes' => ['nullable', 'string'],
        ]);

        $variantIds = collect($validated['items'])->pluck('variant_id');
        $variants = ProductVariant::whereIn('id_variant', $variantIds)->get()->keyBy('id_variant');

        $totalQuotaUnits = 0;
        $totalAmount = 0;
        $itemsData = [];

        foreach ($validated['items'] as $item) {
            $variant = $variants[$item['variant_id']];
            $qty = (int) $item['quantity'];
            $subtotal = $variant->price * $qty;
            $quotaUnits = $variant->quota_weight * $qty;

            $totalQuotaUnits += $quotaUnits;
            $totalAmount += $subtotal;

            $itemsData[] = [
                'variant_id' => $variant->id_variant,
                'quantity' => $qty,
                'unit_price' => $variant->price,
                'quota_weight' => $variant->quota_weight,
                'subtotal' => $subtotal,
            ];
        }

        // Cari jadwal produksi dengan kuota cukup
        $schedule = $this->scheduleService->findAvailableSchedule($totalQuotaUnits);

        if (! $schedule) {
            return back()->withErrors([
                'quota' => 'Mohon maaf, belum ada jadwal produksi dengan kuota yang cukup untuk pesanan ini. Silakan hubungi admin.',
            ]);
        }

        $order = DB::transaction(function () use ($schedule, $totalQuotaUnits, $totalAmount, $itemsData, $validated) {
            $order = Order::create([
                'order_code' => 'SC-'.now()->format('Ymd').'-'.Str::upper(Str::random(4)),
                'user_id' => Auth::id(),
                'created_by' => Auth::id(),
                'schedule_id' => $schedule->id_schedule,
                'order_date' => now(),
                'requested_date' => $schedule->production_date,
                'total_quota_units' => $totalQuotaUnits,
                'total_amount' => $totalAmount,
                'order_status' => 'Menunggu Konfirmasi',
                'customer_notes' => $validated['customer_notes'] ?? null,
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create($item);
            }

            return $order;
        });

        return redirect()->route('orders.show', $order->id_order)
            ->with('success', 'Pesanan berhasil dibuat! Perkiraan tanggal siap: '.$schedule->production_date->format('d-m-Y'));
    }

    // Halaman detail status satu pesanan (UI-06)
    public function show(Order $order)
    {
        $order->load('items.variant', 'schedule');

        return view('orders.show', compact('order'));
    }

    // Halaman daftar semua pesanan milik user yang login (UI-06)
    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())
            ->with('schedule')
            ->latest('order_date')
            ->get();

        return view('orders.index', compact('orders'));
    }
}