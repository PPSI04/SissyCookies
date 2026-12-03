@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    {{ __('Daftar Pesanan Saya') }}
                    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                        {{ __('+ Buat Pesanan Baru') }}
                    </a>
                </div>

                <div class="card-body">
                    @if ($orders->isEmpty())
                        <p class="mb-0">{{ __('Belum ada pesanan.') }}</p>
                    @else
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Kode Pesanan</th>
                                    <th>Tanggal Pesan</th>
                                    <th>Perkiraan Siap</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->order_code }}</td>
                                        <td>{{ $order->order_date->format('d-m-Y') }}</td>
                                        <td>{{ $order->requested_date->format('d-m-Y') }}</td>
                                        <td><span class="badge bg-secondary">{{ $order->order_status }}</span></td>
                                        <td>Rp{{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id_order) }}" class="btn btn-sm btn-outline-primary">
                                                {{ __('Detail') }}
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