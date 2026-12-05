@extends('layouts.app')

@section('title', 'Manage Orders | Sissy Cookies')

@section('content')
<div class="container py-4">
    <h1 class="h4 fw-bold sc-title mb-3">Manage Orders</h1>

    @include('admin.orders._flash')

@php
        $paymentFilter = request('payment', '');
        $activeFilterCount = ($status !== '' ? 1 : 0) + ($paymentFilter !== '' ? 1 : 0);
    @endphp

    {{-- Pencarian & Dropdown Filter --}}
    <form method="GET" action="{{ route('admin.orders.index') }}" class="row g-2 align-items-center mb-3">
        <div class="col-md-5">
            <input type="text"
                   name="q"
                   value="{{ $search }}"
                   class="form-control"
                   placeholder="Search order code or customer name">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-sc">Search</button>
        </div>

        <div class="col-auto">
            <div class="dropdown">
                <button class="btn btn-outline-secondary dropdown-toggle"
                        type="button"
                        id="adminOrderFilter"
                        data-bs-toggle="dropdown"
                        data-bs-auto-close="outside"
                        aria-expanded="false">
                    Filter
                    @if ($activeFilterCount > 0)
                        <span class="badge rounded-pill bg-dark ms-1">{{ $activeFilterCount }}</span>
                    @endif
                </button>

                <div class="dropdown-menu dropdown-menu-end p-3 shadow-sm"
                     aria-labelledby="adminOrderFilter"
                     style="min-width: 270px;">

                    {{-- Filter 1: Order Status --}}
                    <div class="mb-2">
                        <label for="filterStatus" class="form-label small fw-semibold mb-1">
                            Order Status
                        </label>
                        <select id="filterStatus" name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            @foreach ($statuses as $s)
                                <option value="{{ $s }}" @selected($status === $s)>
                                    {{ \App\Models\Order::STATUS_LABELS[$s] ?? $s }} ({{ $counts[$s] ?? 0 }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Filter 2: Payment Status --}}
                    <div class="mb-3">
                        <label for="filterPayment" class="form-label small fw-semibold mb-1">
                            Payment Status
                        </label>
                        <select id="filterPayment" name="payment" class="form-select form-select-sm">
                            <option value="">All Payments</option>
                            @foreach (\App\Models\Bill::PAYMENT_LABELS as $dbValue => $label)
                                <option value="{{ $dbValue }}" @selected($paymentFilter === $dbValue)>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="{{ route('admin.orders.index', $search !== '' ? ['q' => $search] : []) }}"
                           class="btn btn-link btn-sm text-decoration-none text-muted px-0">
                            Reset
                        </a>
                        <button type="submit" class="btn btn-sc btn-sm px-3">
                            Apply
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>

    <div class="table-responsive bg-white border rounded">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Order Code</th>
                    <th>Customer</th>
                    <th>Ready Date</th>
                    <th class="text-end">Quota</th>
                    <th class="text-end">Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td class="fw-semibold">{{ $order->order_code }}</td>
                    <td>
                        {{ $order->customerName() }}
                        @unless ($order->user_id)
                            <span class="badge text-bg-secondary">Guest</span>
                        @endunless
                    </td>
                    <td>{{ $order->schedule?->production_date?->format('d M Y') ?? '-' }}</td>
                    <td class="text-end">{{ $order->total_quota_units }}</td>
                    <td class="text-end">{{ \App\Models\Product::rupiah($order->total_amount) }}</td>
                    <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->status_label }}</span>
                @if ($order->bill)
                    <span class="badge {{ $order->bill->payment_status === \App\Models\Bill::LUNAS ? 'bg-success' : 'bg-danger' }}">
                        {{ $order->bill->payment_label }}
                    </span>
                @endif</td>
                    <td class="text-end">
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">View</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No orders found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">{{ $orders->links() }}</div>
</div>
@endsection
