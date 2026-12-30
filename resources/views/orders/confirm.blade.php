@extends('layouts.app')

@section('content')
<style>
    .btn-tosca { background-color: #008080; border-color: #008080; color: #fff; }
    .btn-tosca:hover, .btn-tosca:focus { background-color: #20B2AA; border-color: #20B2AA; color: #fff; }
    .card-header-tosca { background-color: #008080; color: #fff; }
    .text-tosca { color: #008080; }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header card-header-tosca">{{ __('Review & Approve Your Order') }}</div>

                <div class="card-body">
                    @if ($dateChanged)
                        <div class="alert alert-warning">
                            {{ __('The date you requested is fully booked. Here is the nearest available date instead:') }}
                        </div>
                    @endif

                    <p>
                        <strong>{{ __('Requested Date') }}:</strong> {{ $requestedDate->format('d M Y') }}<br>
                        <strong class="text-tosca">{{ __('Estimated Ready Date') }}:</strong>
                        <span class="text-tosca">{{ $schedule->production_date->format('d M Y') }}</span>
                    </p>

                    <table class="table align-middle">
                        <thead>
                            <tr>
                                <th>{{ __('Variant') }}</th>
                                <th>{{ __('Qty') }}</th>
                                <th>{{ __('Unit Price') }}</th>
                                <th>{{ __('Subtotal') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($itemsData as $item)
                                <tr>
                                    <td>{{ $item['product_name'] }} — {{ $item['variant_name'] }}</td>
                                    <td>{{ $item['quantity'] }}</td>
                                    <td>Rp{{ number_format($item['unit_price'], 0, ',', '.') }}</td>
                                    <td>Rp{{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end">{{ __('Total') }}</th>
                                <th>Rp{{ number_format($totalAmount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    <form method="POST" action="{{ route('orders.store') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-tosca">{{ __('Approve & Place Order') }}</button>
                    </form>
                    <a href="{{ route('orders.create') }}" class="btn btn-secondary">{{ __('Change Order') }}</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection