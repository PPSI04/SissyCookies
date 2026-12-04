@extends('layouts.app')

@section('title', $order->order_code . ' | Sissy Cookies')

@section('content')
@php
    $nextLabels = [
        'Dikonfirmasi' => 'Confirm Order',
        'Diproduksi'   => 'Start Production',
        'Siap'         => 'Mark as Ready',
        'Selesai'      => 'Mark as Completed',
    ];
    $next = $order->nextStatus();
@endphp

<div class="container py-4">
    <a href="{{ route('admin.orders.index') }}" class="text-decoration-none sc-back">&larr; Back to orders</a>

    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mb-3">
        <h1 class="h4 fw-bold sc-title mb-0">{{ $order->order_code }}</h1>
        <span class="badge {{ $order->statusBadgeClass() }}">{{ $order->order_status }}</span>
    </div>

    @include('admin.orders._flash')

    <div class="row g-4">
        {{-- Kiri: informasi + item --}}
        <div class="col-lg-8">
            <div class="card mb-3">
                <div class="card-header fw-semibold">Customer</div>
                <div class="card-body">
                    <dl class="row mb-0">
                        <dt class="col-sm-3">Name</dt><dd class="col-sm-9">{{ $order->customerName() }}
                            @unless ($order->user_id) <span class="badge text-bg-secondary">Guest</span> @endunless</dd>
                        <dt class="col-sm-3">Phone / WA</dt><dd class="col-sm-9">{{ $order->customerPhone() }}</dd>
                        <dt class="col-sm-3">Address</dt><dd class="col-sm-9">{{ $order->customerAddress() }}</dd>
                        @if ($order->creator)
                            <dt class="col-sm-3">Entered by</dt><dd class="col-sm-9">{{ $order->creator->name }}</dd>
                        @endif
                        <dt class="col-sm-3">Notes</dt><dd class="col-sm-9 mb-0">{{ $order->customer_notes ?: '-' }}</dd>
                    </dl>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header fw-semibold">Items</div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>Product</th><th class="text-end">Qty</th><th class="text-end">Unit Price</th>
                                <th class="text-end">Quota</th><th class="text-end">Subtotal</th></tr>
                        </thead>
                        <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>
                                    {{ $item->variant?->product?->product_name }} &ndash; {{ $item->variant?->variant_name }}
                                    @if ($item->item_notes)<div class="small text-muted">{{ $item->item_notes }}</div>@endif
                                </td>
                                <td class="text-end">{{ $item->quantity }}</td>
                                <td class="text-end">{{ \App\Models\Product::rupiah($item->unit_price) }}</td>
                                <td class="text-end">{{ $item->quota_weight * $item->quantity }}</td>
                                <td class="text-end">{{ \App\Models\Product::rupiah($item->subtotal) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="fw-bold">
                                <td colspan="3" class="text-end">Total</td>
                                <td class="text-end">{{ $order->total_quota_units }}</td>
                                <td class="text-end">{{ \App\Models\Product::rupiah($order->total_amount) }}</td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            @if ($order->cancel_reject_reason)
                <div class="alert alert-danger">
                    <strong>Reason ({{ $order->order_status }}):</strong> {{ $order->cancel_reject_reason }}
                </div>
            @endif
        </div>

        {{-- Kanan: jadwal + aksi --}}
        <div class="col-lg-4">
            <div class="card mb-3">
                <div class="card-header fw-semibold">Schedule & Payment</div>
                <div class="card-body">
                    <dl class="mb-0">
                        <dt>Ordered at</dt><dd>{{ $order->order_date->format('d M Y H:i') }}</dd>
                        <dt>Requested date</dt><dd>{{ $order->requested_date->format('d M Y') }}</dd>
                        <dt>Ready date</dt><dd>{{ $order->schedule?->production_date?->format('d M Y') ?? '-' }}</dd>
                        @if ($order->completed_at)
                            <dt>Completed at</dt><dd>{{ $order->completed_at->format('d M Y H:i') }}</dd>
                        @endif
                        <dt>Payment</dt>
                        <dd class="mb-0">
                            @if ($order->bill)
                                <span class="badge {{ $order->bill->payment_status === 'Lunas' ? 'text-bg-success' : 'text-bg-warning' }}">
                                    {{ $order->bill->payment_status }}
                                </span>
                            @else
                                <span class="text-muted">No bill yet</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header fw-semibold">Actions</div>
                <div class="card-body d-grid gap-2">
                    @if ($next)
                        <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ $next }}">
                            <button class="btn btn-sc w-100"
                                    onclick="return confirm('{{ $nextLabels[$next] }}?')">{{ $nextLabels[$next] }}</button>
                        </form>
                    @else
                        <p class="text-muted mb-0">No further actions for this order.</p>
                    @endif

                    @if ($order->order_status === 'Menunggu Konfirmasi')
                        <form method="POST" action="{{ route('admin.orders.reject', $order) }}" class="mt-2">
                            @csrf @method('PATCH')
                            <label for="reason" class="form-label small mb-1">Reject reason (required)</label>
                            <textarea id="reason" name="cancel_reject_reason" rows="3"
                                      class="form-control @error('cancel_reject_reason') is-invalid @enderror"
                                      required>{{ old('cancel_reject_reason') }}</textarea>
                            <button class="btn btn-outline-danger w-100 mt-2"
                                    onclick="return confirm('Reject this order?')">Reject Order</button>
                        </form>
                    @endif
                </div>
            </div>

            @if ($order->canReschedule())
                <div class="card">
                    <div class="card-header fw-semibold">Change Ready Date</div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.orders.schedule', $order) }}">
                            @csrf @method('PATCH')
                            <select name="schedule_id" class="form-select @error('schedule_id') is-invalid @enderror" required>
                                @foreach ($schedules as $s)
                                    <option value="{{ $s->id_schedule }}"
                                            @selected($s->id_schedule === $order->schedule_id)
                                            @disabled($s->remaining < $order->total_quota_units)>
                                        {{ $s->production_date->format('d M Y') }}
                                        &mdash; {{ max($s->remaining, 0) }} left
                                        @if ($s->remaining < $order->total_quota_units) (not enough) @endif
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">This order needs {{ $order->total_quota_units }} unit(s).</div>
                            <button class="btn btn-outline-secondary w-100 mt-2">Save Date</button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
