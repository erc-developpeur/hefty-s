@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
    <div class="container">
        <div class="card auth-box">
            <h1>Connexion</h1>

            <form method="POST" action="{{ route('login') }}" class="form-grid">
                @csrf
                <x-field name="email" label="E-mail" type="email" required autofocus autocomplete="email" />
                <x-field name="password" label="Mot de passe" type="password" required autocomplete="current-password" />

                <label class="checkbox">
                    <input type="checkbox" name="remember" value="1"> Se souvenir de moi
                </label>

                <button type="submit" class="btn btn--block"><span>Se connecter</span></button>
            </form>

            <p class="center mt-2">
                Pas encore de compte ? <a href="{{ route('register') }}">Inscris-toi</a>
            </p>
        </div>
    </div>
@endsection
