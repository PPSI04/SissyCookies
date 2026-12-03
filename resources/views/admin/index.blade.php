@extends('layouts.app')

@section('content')
@include('bills._styles')
<div class="container py-4">
    <h1 class="h4">Transactions</h1>
    <p class="text-muted">Track bills and record customer payments.</p>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search bill number, order code, or customer">
        </div>
        <div class="col-md-3">
            <select name="status" class="form-select">
                <option value="">All payment statuses</option>
                <option value="Belum Lunas" @selected(request('status') === 'Belum Lunas')>Unpaid</option>
                <option value="Lunas" @selected(request('status') === 'Lunas')>Paid</option>
            </select>
        </div>
        <div class="col-md-2"><button class="btn btn-tosca w-100">Filter</button></div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>Bill</th><th>Order</th><th>Customer</th><th class="text-end">Total</th>
                    <th>Payment</th><th>Order status</th><th></th>
                </tr>
            </thead>
            <tbody>
            @forelse ($bills as $bill)
                <tr>
                    <td>{{ $bill->bill_number }}<div class="small text-muted">{{ $bill->issued_at->format('d M Y') }}</div></td>
                    <td>{{ $bill->order->order_code }}</td>
                    <td>{{ $bill->order->customer_name }}</td>
                    <td class="text-end">Rp{{ number_format($bill->total_bill, 0, ',', '.') }}</td>
                    <td><span class="badge {{ $bill->isPaid() ? 'badge-paid' : 'badge-unpaid' }}">{{ $bill->payment_label }}</span></td>
                    <td>{{ $bill->order->status_label }}</td>
                    <td class="text-end"><a href="{{ route('admin.bills.show', $bill) }}" class="btn btn-sm btn-outline-tosca">View</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No bills match your filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    {{ $bills->links() }}
</div>
@endsection
