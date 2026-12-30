@extends('layouts.app')

@section('content')
<style>
    .btn-tosca, .btn-tosca:visited { background-color: #008080; border-color: #008080; color: #fff; }
    .btn-tosca:hover, .btn-tosca:focus { background-color: #20B2AA; border-color: #20B2AA; color: #fff; }
    .card-header-tosca { background-color: #008080; color: #fff; }
</style>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header card-header-tosca">{{ __('New Order') }}</div>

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

                    <form method="POST" action="{{ route('orders.preview') }}">
                        @csrf

                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th>{{ __('Product Variant') }}</th>
                                    <th>{{ __('Price') }}</th>
                                    <th style="width: 120px">{{ __('Quantity') }}</th>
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
                            <label for="requested_date" class="form-label">{{ __('Requested Ready Date') }}</label>
                            <input type="date" id="requested_date" name="requested_date"
                                   class="form-control" min="{{ $minDate }}"
                                   value="{{ old('requested_date', $minDate) }}" required>
                            <div class="form-text">{{ __('Orders must be placed at least 2 days before the requested date.') }}</div>
                        </div>

                        <div class="mb-3">
                            <label for="customer_notes" class="form-label">{{ __('Notes (optional)') }}</label>
                            <textarea id="customer_notes" name="customer_notes" class="form-control" rows="2"></textarea>
                        </div>

                        <button type="submit" class="btn btn-tosca">
                            {{ __('Review Order') }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection