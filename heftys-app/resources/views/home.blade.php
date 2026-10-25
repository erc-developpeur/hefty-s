@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    {{-- Hero : l'image de référence de la DA --}}
    <section class="hero">
        <img src="{{ asset('images/hero.png') }}" alt="HEFTY'S : burgers généreux" fetchpriority="high">
        <div class="hero-cta">
            <a href="{{ route('menu.index') }}" class="btn"><span>Commander maintenant</span></a>
            <a href="{{ route('contact.create') }}" class="btn btn--dark"><span>Nos restaurants</span></a>
        </div>
    </section>

    <div class="ticker" aria-hidden="true">
        <div class="ticker-track">
            @for ($i = 0; $i < 2; $i++)
                <span>Smashé minute</span><span>★</span>
                <span>Bœuf français</span><span>★</span>
                <span>Frites maison</span><span>★</span>
                <span>Click &amp; Collect</span><span>★</span>
                <span>Livraison</span><span>★</span>
                <span>Points fidélité</span><span>★</span>
            @endfor
        </div>
    </div>

    {{-- Les incontournables --}}
    <section class="section">
        <div class="container">
            <div class="section-head">
                <h2>Les <span class="text-red">incontournables</span></h2>
                <a href="{{ route('menu.index') }}" class="btn btn--outline"><span>Toute la carte →</span></a>
            </div>

            <div class="product-grid">
                @foreach ($featured as $product)
                    <x-product-card :product="$product" />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Promo --}}
    <section class="promo">
        <div class="container">
            <div>
                <h2>Le mardi,<br>c'est Hefty Day</h2>
                <p>Ton deuxième burger à -30 % tous les mardis, sur place comme à emporter.</p>
                <a href="{{ route('menu.index', ['categorie' => 'burgers']) }}" class="btn mt-2"><span>Je fonce</span></a>
            </div>
            <div class="big" aria-hidden="true">-30%</div>
        </div>
    </section>

    {{-- Nouveautés --}}
    @if ($newProducts->isNotEmpty())
        <section class="section" id="nouveautes">
            <div class="container">
                <div class="section-head">
                    <h2><span class="title-bar">Nouveautés</span></h2>
                </div>

                <div class="product-grid">
                    @foreach ($newProducts as $product)
                        <x-product-card :product="$product" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Avis --}}
    <section class="section" style="padding-top: 0">
        <div class="container">
            <h2>Ils en <span class="text-red">redemandent</span></h2>
            <div class="reviews">
                @foreach ($reviews as $review)
                    <div class="review">
                        <img src="{{ asset('images/'.$review['logo']) }}" alt="{{ $review['source'] }}" loading="lazy">
                        <div>
                            <strong>{{ $review['rating'] }}/5</strong>
                            <small>{{ $review['count'] }} sur {{ $review['source'] }}</small>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Appli fidélité --}}
    <section class="section app-block">
        <div class="container">
            <div>
                <h2>Points.<br><span>Fidélité.</span><br>Réalité.</h2>
                <p>Chaque euro dépensé te rapporte 1 point. Crée ton compte, commande en ligne et suis tes points depuis ton espace.</p>
                <div class="store-badges mt-2">
                    <img src="{{ asset('images/brands/app-store.png') }}" alt="Bientôt sur l'App Store">
                    <img src="{{ asset('images/brands/google-play.png') }}" alt="Bientôt sur Google Play">
                </div>
            </div>

            <div class="points-card">
                @auth
                    <p class="mt-0">Salut {{ auth()->user()->name }}, tu as</p>
                    <div class="points">{{ auth()->user()->loyalty_points }}</div>
                    <p>points fidélité</p>
                    <a href="{{ route('account') }}" class="btn btn--dark"><span>Mon compte</span></a>
                @else
                    <p class="mt-0">Rejoins le club</p>
                    <div class="points">1€ = 1pt</div>
                    <p>sur toutes tes commandes</p>
                    <a href="{{ route('register') }}" class="btn btn--dark"><span>Créer mon compte</span></a>
                @endauth
            </div>
        </div>
    </section>
@endsection
