<div class="y-card h-100 d-flex flex-column">
    <a href="{{ route('menu.show', $product) }}" class="y-card-media" aria-label="Ver {{ $product->name }}">
        @if ($product->imageUrl())
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }}" loading="lazy">
        @else
            <span class="y-card-emoji" aria-hidden="true">{{ config('yeyos.category_icons')[$product->category] ?? '🍕' }}</span>
        @endif
        @if ($product->featured)
            <span class="y-ribbon">⭐ Favorita</span>
        @endif
    </a>
    <div class="p-3 d-flex flex-column flex-grow-1">
        <h3 class="h5 mb-1">{{ $product->name }}</h3>
        <p class="text-muted small flex-grow-1 mb-2">{{ \Illuminate\Support\Str::limit($product->description, 85) }}</p>
        <div class="d-flex justify-content-between align-items-center gap-2">
            <span class="y-price">{{ $product->isSized() ? 'Desde ' : '' }}${{ number_format($product->fromPrice(), 2) }}</span>
            @if ($product->isSized())
                <a href="{{ route('menu.show', $product) }}" class="btn btn-brand btn-sm">Elegir tamaño</a>
            @else
                <form method="POST" action="{{ route('cart.store', $product) }}">
                    @csrf
                    <input type="hidden" name="quantity" value="1">
                    <button type="submit" class="btn btn-brand btn-sm">Agregar</button>
                </form>
            @endif
        </div>
    </div>
</div>
