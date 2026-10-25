@extends('layouts.app')

@section('title', 'Inscription')

@section('content')
    <div class="container">
        <div class="card auth-box">
            <h1>Rejoins le <span class="text-red">club</span></h1>
            <p class="muted">1 € dépensé = 1 point fidélité.</p>

            <form method="POST" action="{{ route('register') }}" class="form-grid">
                @csrf
                <x-field name="name" label="Nom" required autocomplete="name" />
                <x-field name="email" label="E-mail" type="email" required autocomplete="email" />
                <x-field name="phone" label="Téléphone (facultatif)" type="tel" autocomplete="tel" />
                <x-field name="password" label="Mot de passe (8 caractères min.)" type="password" required autocomplete="new-password" />
                <x-field name="password_confirmation" label="Confirme le mot de passe" type="password" required autocomplete="new-password" />

                <button type="submit" class="btn btn--block"><span>Créer mon compte</span></button>
            </form>

            <p class="center mt-2">
                Déjà inscrit ? <a href="{{ route('login') }}">Connecte-toi</a>
            </p>
        </div>
    </div>
@endsection
