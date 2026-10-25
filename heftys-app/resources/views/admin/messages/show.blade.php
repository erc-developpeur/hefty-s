@extends('layouts.admin')

@section('title', $message->subject)

@section('content')
    <div class="admin-head">
        <h1>{{ $message->subject }}</h1>
        <a href="{{ route('admin.messages.index') }}" class="link-button">← Retour</a>
    </div>

    <div class="card" style="max-width: 760px">
        <p class="mt-0">
            <strong>{{ $message->name }}</strong> —
            <a href="mailto:{{ $message->email }}?subject=Re: {{ rawurlencode($message->subject) }}">{{ $message->email }}</a><br>
            <small class="muted">{{ $message->created_at->format('d/m/Y à H:i') }}</small>
        </p>

        {{-- nl2br + e() : on garde les retours à la ligne sans autoriser le HTML --}}
        <p>{!! nl2br(e($message->message)) !!}</p>

        <div class="actions mt-4" style="justify-content: flex-start">
            <a href="mailto:{{ $message->email }}" class="btn btn--small"><span>Répondre</span></a>
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="Supprimer ce message ?">
                @csrf
                @method('DELETE')
                <button type="submit" class="link-button">Supprimer</button>
            </form>
        </div>
    </div>
@endsection
