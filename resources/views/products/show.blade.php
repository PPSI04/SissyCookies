@extends('layouts.app')

@section('title', $product->product_name . ' | Sissy Cookies')

@section('content')
@php
    $available = $product->isAvailable();
    $variants = $product->variants;
    $firstOrderable = $variants->first(fn ($v) => $product->isVariantOrderable($v));
    $buyEnabled = $available && $firstOrderable !== null;
    // Rute pemesanan dibuat modul 5.1.3 (orders.create); sebelum ada, tombol tidak berpindah halaman.
    $orderUrl = Route::has('orders.create') ? route('orders.create') : '#';
@endphp
<div class="container py-4">
    <a href="{{ route('home', ['category' => $product->category]) }}" class="text-decoration-none sc-back">&larr; Back to products</a>

    <div class="row g-4 mt-1">
        <div class="col-md-6">
            @include('products._image', ['product' => $product, 'class' => 'sc-img-detail'])
        </div>

        <div class="col-md-6">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <span class="badge {{ $available ? 'sc-badge-available' : 'sc-badge-unavailable' }}">
                    {{ $available ? 'Available' : 'Not Available' }}
                </span>
                <span class="small text-muted">{{ $product->categoryLabel() }}</span>
            </div>

            <h1 class="h2 fw-bold mb-1">{{ $product->product_name }}</h1>
            <div class="fs-5 fw-semibold sc-price mb-3" id="priceDisplay">
                {{ $firstOrderable ? \App\Models\Product::rupiah($firstOrderable->price) : $product->priceLabel() }}
            </div>

            <div class="mb-3">
                <div class="fw-semibold mb-2">Variant</div>
                @if ($variants->isEmpty())
                    <div class="text-muted">No variants available.</div>
                @else
                    <div class="d-flex flex-wrap gap-2" role="radiogroup" aria-label="Variant">
                        @foreach ($variants as $variant)
                            @php $ok = $product->isVariantOrderable($variant); @endphp
                            <div>
                                <input type="radio" class="btn-check" name="variant"
                                       id="variant-{{ $variant->id_variant }}"
                                       value="{{ $variant->id_variant }}"
                                       data-price="{{ $variant->price }}"
                                       @checked($firstOrderable && $firstOrderable->id_variant === $variant->id_variant)
                                       @disabled(! $ok)>
                                <label class="btn sc-variant-label" for="variant-{{ $variant->id_variant }}">
                                    <span class="fw-semibold">{{ $variant->variant_name }}</span>
                                    <span class="ms-1">{{ \App\Models\Product::rupiah($variant->price) }}</span>
                                    @unless ($ok)
                                        <span class="d-block small">Not Available</span>
                                    @endunless
                                </label>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="mb-3">
                <label for="qty" class="fw-semibold mb-2 d-block">Quantity</label>
                <div class="input-group sc-qty">
                    <button type="button" class="btn btn-outline-secondary" id="qtyMinus" aria-label="Decrease quantity" @disabled(! $buyEnabled)>&minus;</button>
                    <input type="number" id="qty" class="form-control text-center" value="1" min="1" max="99" inputmode="numeric" @disabled(! $buyEnabled)>
                    <button type="button" class="btn btn-outline-secondary" id="qtyPlus" aria-label="Increase quantity" @disabled(! $buyEnabled)>+</button>
                </div>
                <div class="small text-muted mt-2" id="totalDisplay"></div>
            </div>

            <a id="buyBtn" href="#" class="btn btn-sc btn-lg w-100 {{ $buyEnabled ? '' : 'disabled' }}"
               @if (! $buyEnabled) aria-disabled="true" tabindex="-1" @endif>
                {{ $buyEnabled ? 'Buy' : 'Not Available' }}
            </a>
            @if ($buyEnabled)
                <div class="small text-muted mt-2">You need to log in to place an order.</div>
            @endif
        </div>
    </div>

    <div class="mt-4">
        <h2 class="h5 fw-bold">Description</h2>
        <p class="mb-0">{!! nl2br(e($product->description ?: 'No description available.')) !!}</p>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const orderUrl = @json($orderUrl);
    const enabled = @json($buyEnabled);
    const radios = document.querySelectorAll('input[name="variant"]');
    const qty = document.getElementById('qty');
    const priceEl = document.getElementById('priceDisplay');
    const totalEl = document.getElementById('totalDisplay');
    const buy = document.getElementById('buyBtn');
    const fmt = n => 'Rp' + Math.round(Number(n)).toLocaleString('id-ID');

    function selected() { return document.querySelector('input[name="variant"]:checked'); }
    function clampQty() {
        let v = parseInt(qty.value, 10);
        if (isNaN(v) || v < 1) v = 1;
        if (v > 99) v = 99;
        qty.value = v;
        return v;
    }
    function refresh() {
        if (!enabled) return;
        const s = selected();
        const q = clampQty();
        if (!s) { totalEl.textContent = ''; buy.classList.add('disabled'); return; }
        priceEl.textContent = fmt(s.dataset.price);
        totalEl.textContent = 'Estimated total: ' + fmt(Number(s.dataset.price) * q);
        buy.classList.remove('disabled');
        buy.href = orderUrl === '#' ? '#' : orderUrl + '?variant=' + encodeURIComponent(s.value) + '&quantity=' + q;
    }

    radios.forEach(r => r.addEventListener('change', refresh));
    qty.addEventListener('input', refresh);
    document.getElementById('qtyMinus').addEventListener('click', () => { qty.value = clampQty() - 1; refresh(); });
    document.getElementById('qtyPlus').addEventListener('click', () => { qty.value = clampQty() + 1; refresh(); });
    buy.addEventListener('click', e => { if (!enabled || buy.getAttribute('href') === '#') e.preventDefault(); });
    refresh();
})();
</script>
@endpush
