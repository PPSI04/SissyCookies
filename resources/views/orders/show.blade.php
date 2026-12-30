@extends('layouts.app')

@section('content')
<style>
    .card-header-tosca { background-color: #008080; color: #fff; }
    .badge-tosca { background-color: #008080; }
    .btn-tosca { background-color: #008080; border-color: #008080; color: #fff; }
    .btn-tosca:hover { background-color: #20B2AA; border-color: #20B2AA; color: #fff; }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header card-header-tosca">
                    {{ __('Order') }} #{{ $order->order_code }}
                </div>

                <div class="card-body">
                    <p>
                        <strong>{{ __('Status') }}:</strong>
                        <span class="badge badge-tosca">{{ $order->status_label }}</span>
                    </p>
                    <p><strong>{{ __('Order Date') }}:</strong> {{ $order->order_date->format('d-m-Y H:i') }}</p>
                    <p><strong>{{ __('Estimated Ready Date') }}:</strong> {{ $order->requested_date->format('d-m-Y') }}</p>

                    <table class="table">
                        <thead>
                            <tr>
                                <th>{{ __('Variant') }}</th>
                                <th>{{ __('Qty') }}</th>
                                <th>{{ __('Unit Price') }}</th>
                                <th>{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->items as $item)
                                <tr>
                                    <td>{{ $item->variant->variant_name ?? '-' }}</td>
                                    <td>{{ $item->quantity }}</td>
                                    <td>Rp{{ number_format($item->unit_price, 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">{{ __('Total') }}</th>
                                <th>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    @if ($order->customer_notes)
                        <p><strong>{{ __('Notes') }}:</strong> {{ $order->customer_notes }}</p>
                    @endif

                    <a href="{{ route('orders.index') }}" class="btn btn-tosca">
                        {{ __('Back to My Orders') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection