@extends('layouts.app')

@section('content')
@include('bills._styles')
<div class="container py-4" style="max-width: 640px;">
    <a href="{{ url()->previous() }}" class="text-decoration-none text-tosca">&larr; Order Bill</a>

    <div class="card mt-3">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h1 class="h5 mb-1">Order Bill</h1>
                    <div class="text-muted small">{{ $bill->bill_number }} &middot; {{ $order->order_code }}</div>
                </div>
                <span class="badge {{ $bill->isPaid() ? 'badge-paid' : 'badge-unpaid' }}">{{ $bill->payment_label }}</span>
            </div>

            <div class="table-responsive mt-3">
                <table class="table table-sm align-middle">
                    <thead>
                        <tr><th>Item</th><th class="text-center">Qty</th><th class="text-end">Price</th><th class="text-end">Subtotal</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($order->items as $item)
                        <tr>
                            <td>
                                {{ $item->variant->product->product_name }}
                                <span class="text-muted">&ndash; {{ $item->variant->variant_name }}</span>
                            </td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-end">Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                        <tr class="fw-semibold">
                            <td colspan="3">Total</td>
                            <td class="text-end">Rp{{ number_format($bill->total_bill, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            <p class="mb-3 small text-muted">
                Ready date: {{ $order->schedule->production_date->translatedFormat('d F Y') }}
                &middot; Order status: {{ $order->status_label }}
            </p>

            @if ($bill->isPaid())
                <div class="alert alert-success mb-0">Payment received on {{ $bill->paid_at->translatedFormat('d F Y, H:i') }}. Thank you!</div>
            @else
                <div class="alert alert-light border mb-0">
                    Pay by bank transfer, then send the transfer proof to admin via WhatsApp.
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
