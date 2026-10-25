@extends('layouts.app')

@section('title', 'Commande '.$order->reference)

@section('content')
    <div class="container" style="max-width: 720px; padding-top: 56px; padding-bottom: 72px">
        <div class="center">
            <div class="stamp">Merci !</div>
            <h1>Commande <span class="text-red">{{ $order->reference }}</span></h1>
            <p>
                <span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span>
            </p>
            <p>
                @if ($order->mode === 'livraison')
                    Livraison prévue vers <strong>{{ $order->pickup_time }}</strong> au {{ $order->address }}.
                @else
                    À récupérer vers <strong>{{ $order->pickup_time }}</strong> dans ton restaurant Hefty's.
                @endif
            </p>
        </div>

        <div class="card mt-4">
            @foreach ($order->items as $item)
                <div class="summary-line">
                    <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                    <span>{{ format_price($item->subtotal()) }}</span>
                </div>
            @endforeach
            @if ($order->mode === 'livraison')
                <div class="summary-line">
                    <span>Livraison</span><span>{{ format_price(config('heftys.delivery_fee')) }}</span>
                </div>
            @endif
            <div class="summary-line summary-line--total">
                <span>Total</span><span>{{ format_price($order->total) }}</span>
            </div>

            @auth
                <p class="mt-2"><strong>+{{ intdiv($order->total, 100) }} points</strong> fidélité ajoutés à ton compte.</p>
            @endauth
        </div>

        <div class="center mt-4">
            <a href="{{ route('menu.index') }}" class="btn btn--outline"><span>Retour à la carte</span></a>
        </div>
    </div>
@endsection
