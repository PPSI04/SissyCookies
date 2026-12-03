@extends('layouts.app')

@section('content')
@include('bills._styles')
@php($order = $bill->order)
<div class="container py-4">
    <a href="{{ route('admin.bills.index') }}" class="text-decoration-none text-tosca">&larr; Payment Verification</a>

    @if (session('success')) <div class="alert alert-success mt-3">{{ session('success') }}</div> @endif
    @if ($errors->any())
        <div class="alert alert-danger mt-3"><ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <div class="row g-3 mt-1">
        <div class="col-lg-5">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6">Order information</h2>
                <dl class="row mb-0 small">
                    <dt class="col-5">Order ID</dt><dd class="col-7">{{ $order->order_code }}</dd>
                    <dt class="col-5">Bill number</dt><dd class="col-7">{{ $bill->bill_number }}</dd>
                    <dt class="col-5">Customer</dt><dd class="col-7">{{ $order->customer_name }}</dd>
                    <dt class="col-5">Phone</dt><dd class="col-7">{{ $order->customer_phone ?? '-' }}</dd>
                    <dt class="col-5">Ready date</dt><dd class="col-7">{{ $order->schedule->production_date->format('d M Y') }}</dd>
                    <dt class="col-5">Order status</dt><dd class="col-7">{{ $order->status_label }}</dd>
                    <dt class="col-5">Payment</dt>
                    <dd class="col-7"><span class="badge {{ $bill->isPaid() ? 'badge-paid' : 'badge-unpaid' }}">{{ $bill->payment_label }}</span></dd>
                </dl>
            </div></div>
        </div>

        <div class="col-lg-7">
            <div class="card h-100"><div class="card-body">
                <h2 class="h6">Order items</h2>
                <table class="table table-sm align-middle">
                    <thead><tr><th>Item</th><th class="text-center">Qty</th><th class="text-end">Price</th><th class="text-end">Subtotal</th></tr></thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>{{ $item->variant->product->product_name }} &ndash; {{ $item->variant->variant_name }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot><tr class="fw-semibold"><td colspan="3">Total bill</td><td class="text-end">Rp{{ number_format($bill->total_bill, 0, ',', '.') }}</td></tr></tfoot>
                </table>
                @if ($bill->whatsapp_url)
                    <a href="{{ $bill->whatsapp_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-tosca">Send bill via WhatsApp</a>
                @endif
            </div></div>
        </div>
    </div>

    <div class="card mt-3"><div class="card-body">
        <h2 class="h6">Transfer proof verification</h2>
        <p class="small text-muted">Check the transfer proof received via WhatsApp, then record the result here.</p>

        @php($locked = in_array($order->order_status, ['Selesai', 'Dibatalkan', 'Ditolak'], true))

        <form method="POST" action="{{ route('admin.bills.payment', $bill) }}" class="row g-3">
            @csrf @method('PATCH')
            <div class="col-md-4">
                <label class="form-label" for="payment_status">Payment status</label>
                <select id="payment_status" name="payment_status" class="form-select" @disabled($locked)>
                    <option value="Belum Lunas" @selected(old('payment_status', $bill->payment_status) === 'Belum Lunas')>Unpaid</option>
                    <option value="Lunas" @selected(old('payment_status', $bill->payment_status) === 'Lunas')>Paid</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label" for="payment_notes">Payment notes (optional)</label>
                <input id="payment_notes" name="payment_notes" maxlength="255" class="form-control"
                       value="{{ old('payment_notes', $bill->payment_notes) }}" @disabled($locked)>
            </div>
            <div class="col-12">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="amount_verified" name="amount_verified" value="1" @disabled($locked)>
                    <label class="form-check-label" for="amount_verified">
                        The amount on the transfer proof matches the bill total (Rp{{ number_format($bill->total_bill, 0, ',', '.') }}).
                    </label>
                </div>
                <div class="form-text">Required when setting the status to Paid.</div>
            </div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-tosca" @disabled($locked)>Save payment status</button>
                <a href="{{ route('admin.bills.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
        </form>

        @if ($bill->isPaid())
            <p class="small text-muted mt-3 mb-0">
                Verified by {{ $bill->verifier?->name ?? '-' }} on {{ $bill->paid_at?->format('d M Y, H:i') }}.
            </p>
        @endif

        <hr>
        <form method="POST" action="{{ route('admin.bills.complete', $bill) }}"
              onsubmit="return confirm('Mark this order as Completed? This records it in the sales report.')">
            @csrf
            <button class="btn btn-outline-tosca" @disabled(! $bill->isPaid() || $order->order_status !== 'Siap')>Mark as Completed</button>
            <span class="small text-muted ms-2">Available when the order is Ready and the bill is Paid.</span>
        </form>
    </div></div>
</div>
@endsection
