@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Buat Pesanan Baru') }}</div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('orders.store') }}">
                        @csrf

                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>Varian Produk</th>
                                    <th>Harga</th>
                                    <th style="width: 120px">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($variants as $variant)
                                    <tr>
                                        <td>
                                            {{ $variant->product->product_name ?? '-' }}
                                            — {{ $variant->variant_name }}
                                        </td>
                                        <td>Rp{{ number_format($variant->price, 0, ',', '.') }}</td>
                                        <td>
                                            <input type="number" min="0"
                                                   name="items[{{ $loop->index }}][quantity]"
                                                   class="form-control" value="0">
                                            <input type="hidden"
                                                   name="items[{{ $loop->index }}][variant_id]"
                                                   value="{{ $variant->id_variant }}">
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <div class="mb-3">
                            <label for="customer_notes" class="form-label">{{ __('Catatan (opsional)') }}</label>
                            <textarea id="customer_notes" name="customer_notes" class="form-control" rows="2"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">
                            {{ __('Pesan Sekarang') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection