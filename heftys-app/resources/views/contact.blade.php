@extends('layouts.app')

@section('title', 'Restaurants & contact')

@section('content')
    <div class="container" style="padding-bottom: 72px">
        <div class="page-head">
            <h1>Nos <span class="text-red">restaurants</span></h1>
        </div>

        <div class="restaurants">
            @foreach ($restaurants as $restaurant)
                <div class="card restaurant">
                    <h3>{{ $restaurant['name'] }}</h3>
                    <p>{{ $restaurant['address'] }}</p>
                    <p class="muted">{{ $restaurant['hours'] }}</p>
                    <a class="btn btn--small btn--outline mt-2" target="_blank" rel="noopener"
                       href="https://www.google.com/maps/search/?api=1&query={{ urlencode($restaurant['address']) }}">
                        <span>Itinéraire</span>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="two-cols">
            <div class="card">
                <h2>Écris-nous</h2>
                <form method="POST" action="{{ route('contact.store') }}" class="form-grid">
                    @csrf
                    <div class="form-grid form-grid--2">
                        <x-field name="name" label="Nom" :value="auth()->user()?->name" required />
                        <x-field name="email" label="E-mail" type="email" :value="auth()->user()?->email" required />
                    </div>
                    <x-field name="subject" label="Sujet" required />
                    <x-field name="message" label="Message" type="textarea" required />
                    <div>
                        <button type="submit" class="btn"><span>Envoyer</span></button>
                    </div>
                </form>
            </div>

            <aside class="card">
                <h3>Une question rapide ?</h3>
                <p>Appelle-nous au <strong>{{ config('heftys.phone') }}</strong>.</p>
                <p>Pour les commandes de groupe (plus de 20 burgers), contacte-nous 48 h à l'avance.</p>
                <h3 class="mt-4">Aussi en livraison sur</h3>
                <img src="{{ asset('images/brands/deliveroo.png') }}" alt="Deliveroo" style="max-width: 180px">
            </aside>
        </div>
    </div>
@endsection
