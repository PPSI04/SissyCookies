@extends('layouts.app')

@section('title', 'Manage Orders | Sissy Cookies')

@section('content')
<div class="container py-4">
    <h1 class="h4 fw-bold sc-title mb-3">Manage Orders</h1>

    @include('admin.orders._flash')

    {{-- Filter status --}}
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('admin.orders.index', ['q' => $search]) }}"
           class="sc-pill {{ $status === '' ? 'active' : '' }}">All</a>
        @foreach ($statuses as $s)
            <a href="{{ route('admin.orders.index', ['status' => $s, 'q' => $search]) }}"
               class="sc-pill {{ $status === $s ? 'active' : '' }}">
                {{ $s }} ({{ $counts[$s] ?? 0 }})
            </a>
        @endforeach
    </div>

    {{-- Pencarian --}}
    <form method="GET" class="row g-2 mb-3">
        @if ($status !== '')
            <input type="hidden" name="status" value="{{ $status }}">
        @endif
        <div class="col-md-5">
            <input type="text" name="q" value="{{ $search }}" class="form-control"
                   placeholder="Search order code or customer name">
        </div>
        <div class="col-auto"><button class="btn btn-sc">Search</button></div>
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
                    <td><span class="badge {{ $order->statusBadgeClass() }}">{{ $order->order_status }}</span></td>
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
