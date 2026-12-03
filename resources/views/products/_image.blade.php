@if ($product->imageSrc())
    <img src="{{ $product->imageSrc() }}" alt="{{ $product->product_name }}" class="sc-img {{ $class ?? '' }}" loading="lazy">
@else
    <div class="sc-img sc-img-placeholder {{ $class ?? '' }}" role="img" aria-label="No photo available">
        <span>No photo</span>
    </div>
@endif
