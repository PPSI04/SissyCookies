
@extends('layouts.app')

@section('title', 'Sissy Cookies | Products')

@section('content')
<div class="container py-4">
    <div class="text-center mb-4">
        <h1 class="h3 fw-bold sc-title mb-1">
            Sissy Cookies
        </h1>

        <p class="text-muted mb-0">
            Homemade cookies, brownies and cakes, made to order.
        </p>
    </div>

    {{-- Pilihan kategori --}}
    <div
        class="d-flex flex-wrap justify-content-center gap-2 mb-4"
        role="navigation"
        aria-label="Product categories"
    >
        <a
            href="{{ route('home') }}"
            class="sc-pill {{ $selected === null ? 'active' : '' }}"
        >
            All
        </a>

        @foreach ($categories as $key => $label)
            <a
                href="{{ route('home', ['category' => $key]) }}"
                class="sc-pill {{ $selected === $key ? 'active' : '' }}"
            >
                {{ $label }}
            </a>
        @endforeach
    </div>

    @if ($loadError)
        <div class="alert alert-danger" role="alert">
            Product data could not be loaded.
            Please try again later.
        </div>

    @elseif ($variants->isEmpty())
        <div class="text-center text-muted py-5">
            {{ $selected
                ? 'No products in this category yet.'
                : 'No products are available yet.' }}
        </div>

    @else
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 row-cols-xl-4 g-4">

            @foreach ($variants as $variant)
                <div class="col">
                    @include('products._card', [
                        'variant' => $variant
                    ])
                </div>
            @endforeach

        </div>
    @endif
</div>
@endsection
