@extends('layouts.app')

@section('title', 'Mon compte')

@section('content')
    <div class="container">
        <div class="page-head">
            <h1>Salut <span class="text-red">{{ $user->name }}</span></h1>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="link-button">Se déconnecter</button>
            </form>
        </div>

        <div class="two-cols">
            <section>
                <h2>Mes commandes</h2>

                @if ($orders->isEmpty())
                    <div class="empty">
                        <p>Aucune commande pour l'instant.</p>
                        <a href="{{ route('menu.index') }}" class="btn"><span>Commander</span></a>
                    </div>
                @else
                    <div class="table-wrap">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Référence</th>
                                    <th>Date</th>
                                    <th>Articles</th>
                                    <th>Statut</th>
                                    <th class="right">Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td><a href="{{ route('checkout.show', $order) }}">{{ $order->reference }}</a></td>
                                        <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                        <td>{{ $order->items->sum('quantity') }}</td>
                                        <td><span class="badge {{ $order->status->badge() }}">{{ $order->status->label() }}</span></td>
                                        <td class="right">{{ format_price($order->total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <aside class="points-card" style="transform: rotate(-2deg); color: var(--white)">
                <p class="mt-0">Mes points fidélité</p>
                <div class="points">{{ $user->loyalty_points }}</div>
                <p class="mb-0">Encore {{ max(0, 100 - $user->loyalty_points % 100) }} points avant ton prochain burger offert.</p>
            </aside>
        </div>
    </div>
@endsection
