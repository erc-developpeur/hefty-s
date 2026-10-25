@extends('layouts.admin')

@section('title', 'Tableau de bord')

@section('content')
    <div class="admin-head">
        <h1>Tableau de bord</h1>
        <span class="muted">{{ now()->translatedFormat('l d F Y') }}</span>
    </div>

    <div class="stats">
        <div class="stat"><strong>{{ format_price($revenueToday) }}</strong>Chiffre d'affaires du jour</div>
        <div class="stat"><strong>{{ $ordersToday }}</strong>Commandes aujourd'hui</div>
        <div class="stat"><strong>{{ $pendingOrders }}</strong>En attente</div>
        <div class="stat"><strong>{{ $unreadMessages }}</strong>Messages non lus</div>
        <div class="stat"><strong>{{ $unavailableProducts }}</strong>Produits indisponibles</div>
    </div>

    <h2>Dernières commandes</h2>
    @include('admin.orders._table', ['orders' => $latestOrders])
@endsection
