@extends('layouts.app')

@section('title', 'Mon panier')

@section('content')
    <div class="container">
        <div class="page-head">
            <h1>Mon <span class="text-red">panier</span></h1>
        </div>

        @if ($lines->isEmpty())
            <div class="empty">
                <h3>Ton panier est vide</h3>
                <p>Il est temps de faire un tour sur la carte.</p>
                <a href="{{ route('menu.index') }}" class="btn"><span>Voir la carte</span></a>
            </div>
        @else
            <div class="two-cols">
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th colspan="2">Produit</th>
                                <th>Quantité</th>
                                <th class="right">Sous-total</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($lines as $line)
                                <tr>
                                    <td><img class="thumb" src="{{ $line['product']->image_url }}" alt=""></td>
                                    <td>
                                        <strong>{{ $line['product']->name }}</strong><br>
                                        <small class="muted">{{ $line['product']->formatted_price }} l'unité</small>
                                    </td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.update', $line['product']) }}" class="qty-form">
                                            @csrf
                                            @method('PATCH')
                                            <input type="number" name="quantity" value="{{ $line['quantity'] }}" min="0" max="{{ \App\Services\Cart::MAX_QUANTITY }}" aria-label="Quantité">
                                            <button type="submit" class="link-button">OK</button>
                                        </form>
                                    </td>
                                    <td class="right"><strong>{{ format_price($line['subtotal']) }}</strong></td>
                                    <td>
                                        <form method="POST" action="{{ route('cart.remove', $line['product']) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="link-button" aria-label="Retirer {{ $line['product']->name }}">Retirer</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <aside class="card">
                    <h3>Récapitulatif</h3>
                    <div class="summary-line"><span>Articles</span><span>{{ $lines->sum('quantity') }}</span></div>
                    <div class="summary-line summary-line--total"><span>Total</span><span>{{ format_price($total) }}</span></div>
                    <p class="muted"><small>Frais de livraison calculés à l'étape suivante.</small></p>
                    <a href="{{ route('checkout.create') }}" class="btn btn--block"><span>Passer commande</span></a>
                    <a href="{{ route('menu.index') }}" class="btn btn--outline btn--block mt-2"><span>Continuer mes achats</span></a>
                </aside>
            </div>
        @endif
    </div>
@endsection
