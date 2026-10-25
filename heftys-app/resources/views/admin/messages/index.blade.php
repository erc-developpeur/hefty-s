@extends('layouts.admin')

@section('title', 'Messages')

@section('content')
    <div class="admin-head">
        <h1>Messages</h1>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Reçu le</th>
                    <th>De</th>
                    <th>Sujet</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>{{ $message->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $message->name }}</td>
                        <td>
                            @unless ($message->read_at)
                                <span class="badge badge--red">Nouveau</span>
                            @endunless
                            <a href="{{ route('admin.messages.show', $message) }}">{{ $message->subject }}</a>
                        </td>
                        <td class="right"><a href="{{ route('admin.messages.show', $message) }}">Lire</a></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="center muted">Aucun message.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $messages->links() }}
@endsection
