@extends('layouts.admin')

@section('title', 'Catégories')

@section('content')
    <div class="admin-head">
        <h1>Catégories</h1>
        <a href="{{ route('admin.categories.create') }}" class="btn"><span>+ Nouvelle catégorie</span></a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>Position</th>
                    <th>Nom</th>
                    <th>Produits</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($categories as $category)
                    <tr>
                        <td>{{ $category->position }}</td>
                        <td><strong>{{ $category->name }}</strong> <small class="muted">/{{ $category->slug }}</small></td>
                        <td>{{ $category->products_count }}</td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.categories.edit', $category) }}">Modifier</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}"
                                      data-confirm="Supprimer la catégorie « {{ $category->name }} » ?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="link-button">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
