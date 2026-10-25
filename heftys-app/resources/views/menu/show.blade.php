@extends('layouts.app')

@section('title', $product->name)
@section('description', $product->description ?? $product->name)

@section('content')
    <div class="container">
        <div class="product-detail">
            <div class="product-detail__media">
                <img src="{{ $product->image_url }}" alt="{{ $product->name }}">
            </div>

            <div>
                <a href="{{ route('menu.index', ['categorie' => $product->category->slug]) }}" class="chip">
                    ← {{ $product->category->name }}
                </a>

                <h1 class="mt-2">{{ $product->name }}</h1>

                @if ($product->description)
                    <p>{{ $product->description }}</p>
                @endif

                <p class="price">{{ $product->formatted_price }}</p>

                @if ($product->is_available)
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="add-form">
                        @csrf
                        <input type="number" name="quantity" value="1" min="1" max="{{ \App\Services\Cart::MAX_QUANTITY }}" aria-label="Quantité">
                        <button type="submit" class="btn"><span>Ajouter au panier</span></button>
                    </form>
                    @error('quantity')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                @else
                    <p class="tag tag--dark" style="position: static; display: inline-block">Victime de son succès : indisponible</p>
                @endif
            </div>
        </div>

        @if ($suggestions->isNotEmpty())
            <section class="section" style="padding-top: 24px">
                <h2>Ça irait bien avec</h2>
                <div class="product-grid">
                    @foreach ($suggestions as $suggestion)
                        <x-product-card :product="$suggestion" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
