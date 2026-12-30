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
        <div class="col-md-10">
            <div class="card">
                <div class="card-header card-header-tosca d-flex justify-content-between align-items-center">
                    {{ __('My Orders') }}
                    <a href="{{ route('orders.create') }}" class="btn btn-tosca btn-sm">
                        {{ __('+ New Order') }}
                    </a>
                </div>

                <div class="card-body">
                    @if ($orders->isEmpty())
                        <p class="mb-0">{{ __('No orders yet.') }}</p>
                    @else
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>{{ __('Order Code') }}</th>
                                    <th>{{ __('Order Date') }}</th>
                                    <th>{{ __('Est. Ready Date') }}</th>
                                    <th>{{ __('Status') }}</th>
                                    <th>{{ __('Total') }}</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_code }}</td>
                                        <td>{{ $order->order_date->format('d-m-Y') }}</td>
                                        <td>{{ $order->requested_date->format('d-m-Y') }}</td>
                                        <td><span class="badge badge-tosca">{{ $order->status_label }}</span></td>
                                        <td>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                                {{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection