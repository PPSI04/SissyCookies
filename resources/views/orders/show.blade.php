@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">

            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <div class="card">
                <div class="card-header">
                    {{ __('Pesanan') }} #{{ $order->order_code }}
                </div>

                <div class="card-body">
                    <p>
                        <strong>Status:</strong>
                        <span class="badge bg-secondary">{{ $order->order_status }}</span>
                    </p>
                    <p><strong>Tanggal Pesan:</strong> {{ $order->order_date->format('d-m-Y H:i') }}</p>
                    <p><strong>Perkiraan Tanggal Siap:</strong> {{ $order->requested_date->format('d-m-Y') }}</p>

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Varian</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                                <th>Subtotal</th>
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
                                <th colspan="3" class="text-end">Total</th>
                                <th>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>

                    @if ($order->customer_notes)
                        <p><strong>Catatan:</strong> {{ $order->customer_notes }}</p>
                    @endif

                    <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                        {{ __('Kembali ke Daftar Pesanan') }}
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection