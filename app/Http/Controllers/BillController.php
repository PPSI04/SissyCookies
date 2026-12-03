<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdatePaymentRequest;
use App\Models\Bill;
use App\Models\Order;
use App\Services\BillingService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BillController extends Controller
{
    public function __construct(private BillingService $billing)
    {
    }

    /** UI-12 (sisi Customer): Order Bill. Hanya pemilik pesanan. */
    public function showForCustomer(Request $request, Order $order): View
    {
        abort_unless($order->user_id !== null && $order->user_id === $request->user()->getKey(), 403);

        $order->load(['items.variant.product', 'schedule', 'bill']);
        abort_if($order->bill === null, 404);

        return view('bills.customer', ['order' => $order, 'bill' => $order->bill]);
    }

    /** UI-10: daftar transaksi/tagihan untuk Admin (mencatat pembayaran). */
    public function index(Request $request): View
    {
        $bills = Bill::with('order.customer')
            ->when($request->filled('status'), fn ($q) => $q->where('payment_status', $request->string('status')))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . $request->string('q') . '%';
                $q->where(fn ($w) => $w->where('bill_number', 'like', $term)
                    ->orWhereHas('order', fn ($o) => $o->where('order_code', 'like', $term)
                        ->orWhere('guest_name', 'like', $term)
                        ->orWhereHas('customer', fn ($c) => $c->where('name', 'like', $term))));
            })
            ->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        return view('admin.bills.index', ['bills' => $bills]);
    }

    /** UI-12 (sisi Admin): Payment Verification. */
    public function show(Bill $bill): View
    {
        $bill->load(['order.items.variant.product', 'order.schedule', 'order.customer', 'verifier']);

        return view('admin.bills.show', ['bill' => $bill]);
    }

    public function updatePayment(UpdatePaymentRequest $request, Bill $bill): RedirectResponse
    {
        try {
            $this->billing->updatePaymentStatus(
                $bill,
                $request->user(),
                $request->validated('payment_status'),
                $request->validated('payment_notes')
            );
        } catch (DomainException $e) {
            return back()->withErrors(['payment_status' => $e->getMessage()])->withInput();
        }

        return back()->with('success', 'Payment status updated.');
    }

    /** "Mark as Completed" (UC-09): mencatat transaksi ke laporan penjualan. */
    public function complete(Bill $bill): RedirectResponse
    {
        try {
            $this->billing->completeOrder($bill);
        } catch (DomainException $e) {
            return back()->withErrors(['complete' => $e->getMessage()]);
        }

        return back()->with('success', 'Order completed and recorded in the sales report.');
    }
}
