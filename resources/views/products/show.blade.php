
@extends('layouts.app')

@section('title', $variant->variant_name . ' | Sissy Cookies')

@section('content')
@php
    $available = $product
        && $product->availability_status === 'available'
        && $variant->is_available;

    $price = (float) $variant->price;

    // Rute pemesanan dibuat pada modul 5.1.3.
    $orderUrl = Route::has('orders.create')
        ? route('orders.create')
        : '#';
@endphp

<div class="container py-4">

    {{-- Kembali ke katalog kategori --}}
    <a
        href="{{ route('home', ['category' => $product->category]) }}"
        class="text-decoration-none sc-back"
    >
        &larr; Back to products
    </a>

    <div class="row g-4 mt-1">

        {{-- Foto produk --}}
        <div class="col-md-6">
            @include('products._image', [
                'product' => $product,
                'class' => 'sc-img-detail'
            ])
        </div>

        {{-- Informasi varian --}}
        <div class="col-md-6">

            {{-- Status dan kategori --}}
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">

                <span class="badge {{ $available
                    ? 'sc-badge-available'
                    : 'sc-badge-unavailable' }}"
                >
                    {{ $available
                        ? 'Available'
                        : 'Not Available' }}
                </span>

                <span class="badge sc-category-badge">
                    {{ $product->categoryLabel() }}
                </span>

            </div>

            {{-- Nama varian sebagai judul utama --}}
            <h1 class="h2 fw-bold mb-1">
                {{ $variant->variant_name }}
            </h1>

            {{-- Nama produk induk --}}
            <div class="text-muted mb-2">
                {{ $product->product_name }}
            </div>

            {{-- Harga langsung dari varian --}}
            <div class="fs-5 fw-semibold sc-price mb-3">
                {{ \App\Models\Product::rupiah($variant->price) }}
            </div>

            {{-- Quantity --}}
            <div class="mb-3">

                <label
                    for="qty"
                    class="fw-semibold mb-2 d-block"
                >
                    Quantity
                </label>

                <div class="input-group sc-qty">

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="qtyMinus"
                        aria-label="Decrease quantity"
                        @disabled(! $available)
                    >
                        &minus;
                    </button>

                    <input
                        type="number"
                        id="qty"
                        class="form-control text-center"
                        value="1"
                        min="1"
                        max="99"
                        inputmode="numeric"
                        @disabled(! $available)
                    >

                    <button
                        type="button"
                        class="btn btn-outline-secondary"
                        id="qtyPlus"
                        aria-label="Increase quantity"
                        @disabled(! $available)
                    >
                        +
                    </button>

                </div>

                <div
                    class="small text-muted mt-2"
                    id="totalDisplay"
                ></div>

            </div>

            {{-- Tombol pemesanan --}}
            <a
                id="buyBtn"
                href="#"
                class="btn btn-sc btn-lg w-100 {{ $available ? '' : 'disabled' }}"
                data-order-url="{{ $orderUrl }}"
                data-enabled="{{ $available ? '1' : '0' }}"
                data-variant-id="{{ $variant->id_variant }}"
                data-price="{{ $variant->price }}"
                @if (! $available)
                    aria-disabled="true"
                    tabindex="-1"
                @endif
            >
                {{ $available ? 'Buy' : 'Not Available' }}
            </a>

            @if ($available)
                <div class="small text-muted mt-2">
                    You need to log in to place an order.
                </div>
            @endif

        </div>
    </div>

    {{-- Deskripsi produk --}}
    <div class="mt-4">

        <h2 class="h5 fw-bold">
            Description
        </h2>

        <p class="mb-0">
            {!! nl2br(e(
                $product->description ?: 'No description available.'
            )) !!}
        </p>

    </div>

</div>
@endsection

@push('scripts')
<script>
(function () {
    const buy = document.getElementById('buyBtn');

    if (!buy) {
        return;
    }

    const orderUrl = buy.dataset.orderUrl;
    const enabled = buy.dataset.enabled === '1';
    const variantId = buy.dataset.variantId;
    const price = Number(buy.dataset.price);

    const qty = document.getElementById('qty');
    const totalEl = document.getElementById('totalDisplay');

    const fmt = function (number) {
        return 'Rp' + Math.round(Number(number))
            .toLocaleString('id-ID');
    };

    function clampQty() {
        let value = parseInt(qty.value, 10);

        if (isNaN(value) || value < 1) {
            value = 1;
        }

        if (value > 99) {
            value = 99;
        }

        qty.value = value;

        return value;
    }

    function refresh() {
        if (!enabled) {
            return;
        }

        const quantity = clampQty();
        const total = price * quantity;

        totalEl.textContent =
            'Estimated total: ' + fmt(total);

        if (orderUrl !== '#') {
            buy.href = orderUrl
                + '?variant=' + encodeURIComponent(variantId)
                + '&quantity=' + quantity;
        }
    }

    if (enabled) {
        qty.addEventListener('input', refresh);

        document.getElementById('qtyMinus')
            .addEventListener('click', function () {
                qty.value = clampQty() - 1;
                refresh();
            });

        document.getElementById('qtyPlus')
            .addEventListener('click', function () {
                qty.value = clampQty() + 1;
                refresh();
            });
    }

    buy.addEventListener('click', function (event) {
        if (!enabled || orderUrl === '#') {
            event.preventDefault();
        }
    });

    refresh();
})();
</script>
@endpush
