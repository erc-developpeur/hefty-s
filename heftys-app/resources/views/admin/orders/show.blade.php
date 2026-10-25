@extends('layouts.admin')

@section('title', 'Commande '.$order->reference)

@section('content')
    <div class="admin-head">
        <h1>Commande {{ $order->reference }}</h1>
        <a href="{{ route('admin.orders.index') }}" class="link-button">← Retour</a>
    </div>

    <div class="two-cols">
        <div class="card">
            <h3>Contenu</h3>
            @foreach ($order->items as $item)
                <div class="summary-line">
                    <span>{{ $item->quantity }} × {{ $item->product_name }}</span>
                    <span>{{ format_price($item->subtotal()) }}</span>
                </div>
            @endforeach
            <div class="summary-line summary-line--total">
                <span>Total</span><span>{{ format_price($order->total) }}</span>
            </div>

            @if ($order->note)
                <h3 class="mt-4">Note du client</h3>
                <p>{{ $order->note }}</p>
            @endif
        </div>

        <aside class="stack">
            <div class="card">
                <h3>Statut</h3>
                <form method="POST" action="{{ route('admin.orders.update', $order) }}" class="form-grid">
                    @csrf
                    @method('PATCH')
                    <select name="status" aria-label="Statut de la commande">
                        @foreach (\App\Enums\OrderStatus::cases() as $status)
                            <option value="{{ $status->value }}" @selected($order->status === $status)>{{ $status->label() }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn--block"><span>Mettre à jour</span></button>
                </form>
            </div>

            <div class="card">
                <h3>Client</h3>
                <p class="mt-0">
                    <strong>{{ $order->customer_name }}</strong>
                    @if ($order->user)
                        <span class="badge badge--green">Compte client</span>
                    @endif
                    <br>
                    <a href="mailto:{{ $order->customer_email }}">{{ $order->customer_email }}</a><br>
                    <a href="tel:{{ $order->customer_phone }}">{{ $order->customer_phone }}</a>
                </p>
                <p>
                    <strong>{{ $order->mode === 'livraison' ? 'Livraison' : 'À emporter' }}</strong> à {{ $order->pickup_time }}
                    @if ($order->address)
                        <br>{{ $order->address }}
                    @endif
                </p>
                <p class="muted mb-0"><small>Passée le {{ $order->created_at->format('d/m/Y à H:i') }}</small></p>
            </div>
        </aside>
    </div>
@endsection
