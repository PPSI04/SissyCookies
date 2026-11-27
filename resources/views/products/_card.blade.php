
@php
    $product = $variant->product;

    $available = $product
        && $product->availability_status === 'available'
        && $variant->is_available;
@endphp

<div class="card sc-card h-100 {{ $available ? '' : 'sc-card-unavailable' }}">

    {{-- Foto produk --}}
    <a
        href="{{ route('products.show', $product) }}"
        class="text-decoration-none"
        tabindex="-1"
        aria-hidden="true"
    >
        @include('products._image', [
            'product' => $product,
            'class' => 'card-img-top'
        ])
    </a>

    <div class="card-body d-flex flex-column">

        {{-- Nama varian dan status --}}
        <div class="d-flex justify-content-between align-items-start gap-2 mb-2">

            <h2 class="h6 card-title mb-0">
                <a
                    href="{{ route('products.show', $product) }}"
                    class="sc-card-link"
                >
                    {{ $variant->variant_name }}
                </a>
            </h2>

            <span class="badge {{ $available
                ? 'sc-badge-available'
                : 'sc-badge-unavailable' }}"
            >
                {{ $available
                    ? 'Available'
                    : 'Not Available' }}
            </span>
        </div>

        {{-- Nama produk induk --}}
        <div class="small text-muted mb-2">
            {{ $product->product_name }}
        </div>

        {{-- Badge kategori --}}
        <div class="mb-2">
            <span class="badge sc-category-badge">
                {{ $product->categoryLabel() }}
            </span>
        </div>

        {{-- Harga varian --}}
        <div class="fw-semibold mb-3 sc-price">
            {{ \App\Models\Product::rupiah($variant->price) }}
        </div>

        {{-- Detail produk --}}
        <a
            href="{{ route('products.show', $product) }}"
            class="btn btn-sc btn-sm mt-auto"
        >
            View Details
        </a>

    </div>
</div>
