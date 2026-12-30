<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\ProductVariant;
use App\Services\ScheduleService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    protected int $leadTimeDays = 2;

    public function __construct(protected ScheduleService $scheduleService)
    {
    }

    public function create()
    {
        $variants = ProductVariant::where('is_available', true)->with('product')->get();
        $minDate = Carbon::today()->addDays($this->leadTimeDays)->toDateString();

        return view('orders.create', compact('variants', 'minDate'));
    }

    public function preview(Request $request)
    {
        $validated = $this->validateOrderInput($request);
        $itemsData = $this->buildItems($validated['items']);

        $totalQuotaUnits = array_sum(array_column($itemsData, 'quota_units'));
        $totalAmount = array_sum(array_column($itemsData, 'subtotal'));
        $requestedDate = Carbon::parse($validated['requested_date']);

        $schedule = $this->scheduleService->resolveReadyDate($requestedDate, $totalQuotaUnits);

        if (! $schedule) {
            return back()->withInput()->withErrors([
                'quota' => 'Sorry, there is no available production date with enough quota yet. Please contact the admin.',
            ]);
        }

        session(['pending_order' => [
            'items' => $validated['items'],
            'requested_date' => $validated['requested_date'],
            'customer_notes' => $validated['customer_notes'] ?? null,
        ]]);

        return view('orders.confirm', [
            'itemsData' => $itemsData,
            'totalAmount' => $totalAmount,
            'totalQuotaUnits' => $totalQuotaUnits,
            'requestedDate' => $requestedDate,
            'schedule' => $schedule,
            'dateChanged' => ! $schedule->production_date->isSameDay($requestedDate),
        ]);
    }

    public function store(Request $request)
    {
        $draft = session('pending_order');

        if (! $draft) {
            return redirect()->route('orders.create')
                ->withErrors(['quota' => 'Your order session has expired. Please start again.']);
        }

        $itemsData = $this->buildItems($draft['items']);
        $totalQuotaUnits = array_sum(array_column($itemsData, 'quota_units'));
        $totalAmount = array_sum(array_column($itemsData, 'subtotal'));
        $requestedDate = Carbon::parse($draft['requested_date']);

        $order = DB::transaction(function () use ($itemsData, $totalQuotaUnits, $totalAmount, $requestedDate, $draft) {
            $schedule = $this->scheduleService->resolveReadyDate($requestedDate, $totalQuotaUnits);

            if (! $schedule) {
                abort(409, 'Quota is no longer available for the selected date.');
            }

            $order = Order::create([
                'order_code' => 'SC-'.now()->format('Ymd').'-'.Str::upper(Str::random(4)),
                'user_id' => Auth::id(),
                'created_by' => Auth::id(),
                'schedule_id' => $schedule->id_schedule,
                'order_date' => now(),
                'requested_date' => $schedule->production_date,
                'total_quota_units' => $totalQuotaUnits,
                'total_amount' => $totalAmount,
                'order_status' => Order::MENUNGGU_KONFIRMASI,
                'customer_notes' => $draft['customer_notes'] ?? null,
            ]);

            foreach ($itemsData as $item) {
                $order->items()->create([
                    'variant_id' => $item['variant_id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'quota_weight' => $item['quota_weight'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order;
        });

        session()->forget('pending_order');

        return redirect()->route('orders.show', $order)
            ->with('success', 'Order placed! Estimated ready date: '.$order->requested_date->format('d M Y'));
    }

    public function show(Order $order)
    {
        $order->load('items.variant.product', 'schedule');

        return view('orders.show', compact('order'));
    }

    public function myOrders()
    {
        $orders = Order::where('user_id', Auth::id())->with('schedule')->latest('order_date')->get();

        return view('orders.index', compact('orders'));
    }

    protected function validateOrderInput(Request $request): array
    {
        $minDate = Carbon::today()->addDays($this->leadTimeDays)->toDateString();

        return $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.variant_id' => ['required', 'exists:product_variants,id_variant'],
            'items.*.quantity' => ['required', 'integer', 'min:0'],
            'requested_date' => ['required', 'date', 'after_or_equal:'.$minDate],
            'customer_notes' => ['nullable', 'string'],
        ], [
            'requested_date.after_or_equal' => 'Requested date must be at least 2 days from today.',
        ]);
    }

    protected function buildItems(array $items): array
    {
        $variantIds = collect($items)->pluck('variant_id');
        $variants = ProductVariant::whereIn('id_variant', $variantIds)->with('product')->get()->keyBy('id_variant');

        $itemsData = [];

        foreach ($items as $item) {
            $qty = (int) $item['quantity'];
            if ($qty < 1) {
                continue;
            }

            $variant = $variants[$item['variant_id']];

            $itemsData[] = [
                'variant_id' => $variant->id_variant,
                'variant_name' => $variant->variant_name,
                'product_name' => $variant->product->product_name ?? '-',
                'quantity' => $qty,
                'unit_price' => $variant->price,
                'quota_weight' => $variant->quota_weight,
                'quota_units' => $variant->quota_weight * $qty,
                'subtotal' => $variant->price * $qty,
            ];
        }

        if (empty($itemsData)) {
            abort(422, 'No items selected.');
        }

        return $itemsData;
    }
}