@props(['product'])

<article @class(['product-card', 'is-unavailable' => ! $product->is_available])>
    @if (! $product->is_available)
        <span class="tag tag--dark">Indispo</span>
    @elseif ($product->is_new)
        <span class="tag">New</span>
    @endif

    <div class="product-card__media">
        <img src="{{ $product->image_url }}" alt="{{ $product->name }}" loading="lazy">
    </div>

    <div class="product-card__body">
        <h3><a href="{{ route('menu.show', $product) }}">{{ $product->name }}</a></h3>
        @if ($product->description)
            <p>{{ Str::limit($product->description, 80) }}</p>
        @endif

        <div class="product-card__footer">
            <span class="price">{{ $product->formatted_price }}</span>

            @if ($product->is_available)
                <form method="POST" action="{{ route('cart.add', $product) }}">
                    @csrf
                    <button type="submit" class="btn btn--small" aria-label="Ajouter {{ $product->name }} au panier">
                        <span>+ Ajouter</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
</article>
