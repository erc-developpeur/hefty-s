@extends('layouts.app')

@section('title', 'Commande')

@section('content')
    @php($user = auth()->user())

    <div class="container">
        <div class="page-head">
            <h1>Ta <span class="text-red">commande</span></h1>
            @guest
                <p class="muted mb-0">
                    Déjà client ? <a href="{{ route('login') }}">Connecte-toi</a> pour gagner des points fidélité.
                </p>
            @endguest
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" class="two-cols">
            @csrf

            <div class="card stack">
                <h3>1. Retrait ou livraison</h3>
                <div class="radio-cards">
                    <label>
                        <input type="radio" name="mode" value="emporter" @checked(old('mode', 'emporter') === 'emporter')>
                        À emporter
                    </label>
                    <label>
                        <input type="radio" name="mode" value="livraison" @checked(old('mode') === 'livraison')>
                        Livraison (+{{ format_price($deliveryFee) }})
                    </label>
                </div>

                <div id="address-field">
                    <x-field name="address" label="Adresse de livraison" placeholder="12 rue du Burger, 75011 Paris" />
                </div>

                <div class="field">
                    <label for="pickup_time">Créneau souhaité</label>
                    <select id="pickup_time" name="pickup_time" required>
                        @foreach ($slots as $slot)
                            <option value="{{ $slot }}" @selected(old('pickup_time') === $slot)>{{ $slot }}</option>
                        @endforeach
                    </select>
                    @error('pickup_time')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <h3 class="mt-4">2. Tes coordonnées</h3>
                <div class="form-grid form-grid--2">
                    <x-field name="customer_name" label="Nom" :value="$user?->name" required />
                    <x-field name="customer_phone" label="Téléphone" type="tel" :value="$user?->phone" required />
                </div>
                <x-field name="customer_email" label="E-mail" type="email" :value="$user?->email" required />
                <x-field name="note" label="Une précision ? (allergies, sans oignons…)" type="textarea" />
            </div>

            <aside class="card">
                <h3>Récapitulatif</h3>
                @foreach ($lines as $line)
                    <div class="summary-line">
                        <span>{{ $line['quantity'] }} × {{ $line['product']->name }}</span>
                        <span>{{ format_price($line['subtotal']) }}</span>
                    </div>
                @endforeach
                <div class="summary-line summary-line--total">
                    <span>Sous-total</span><span>{{ format_price($total) }}</span>
                </div>
                <p class="muted"><small>Paiement au retrait ou à la livraison (CB, espèces, titres-restaurant).</small></p>
                <button type="submit" class="btn btn--block"><span>Valider ma commande</span></button>
            </aside>
        </form>
    </div>
@endsection
