@extends('layouts.admin')

@section('title', 'Commandes')

@section('content')
    <div class="admin-head">
        <h1>Commandes</h1>
    </div>

    <div class="filters">
        <a href="{{ route('admin.orders.index') }}" @class(['chip', 'is-active' => ! $currentStatus])>Toutes</a>
        @foreach (\App\Enums\OrderStatus::cases() as $status)
            <a href="{{ route('admin.orders.index', ['statut' => $status->value]) }}"
               @class(['chip', 'is-active' => $currentStatus === $status])>{{ $status->label() }}</a>
        @endforeach
    </div>

    @include('admin.orders._table')

    {{ $orders->links() }}
@endsection
