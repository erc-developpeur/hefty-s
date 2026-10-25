@extends('layouts.app')

@section('title', 'La carte')

@section('content')
    <div class="container">
        <div class="page-head">
            <h1>La <span class="text-red">carte</span></h1>
            <p class="muted mb-0">Tout est préparé à la commande. Choisis, on s'occupe du reste.</p>
        </div>

        <div class="filters">
            <a href="{{ route('menu.index', ['q' => $search ?: null]) }}" @class(['chip', 'is-active' => ! $currentCategory])>Tout</a>
            @foreach ($categories as $category)
                <a href="{{ route('menu.index', ['categorie' => $category->slug, 'q' => $search ?: null]) }}"
                   @class(['chip', 'is-active' => $currentCategory === $category->slug])>
                    {{ $category->name }}
                </a>
            @endforeach

            <form method="GET" action="{{ route('menu.index') }}" class="search" role="search">
                @if ($currentCategory)
                    <input type="hidden" name="categorie" value="{{ $currentCategory }}">
                @endif
                <input type="search" name="q" value="{{ $search }}" placeholder="Quel burger te tente ?" aria-label="Rechercher un produit">
                <button type="submit" class="btn btn--small"><span>OK</span></button>
            </form>
        </div>

        @forelse ($grouped as $group)
            <section class="menu-category" id="{{ $group['category']->slug }}">
                <h2>{{ $group['category']->name }}</h2>
                <div class="product-grid">
                    @foreach ($group['products'] as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </section>
        @empty
            <div class="empty mt-4">
                <h3>Aucun résultat</h3>
                <p>Rien ne correspond à « {{ $search }} ».</p>
                <a href="{{ route('menu.index') }}" class="btn"><span>Voir toute la carte</span></a>
            </div>
        @endforelse
    </div>
@endsection
