@extends('layouts.admin')

@section('title', 'Produits')

@section('content')
    <div class="admin-head">
        <h1>Produits</h1>
        <a href="{{ route('admin.products.create') }}" class="btn"><span>+ Nouveau produit</span></a>
    </div>

    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th colspan="2">Produit</th>
                    <th>Catégorie</th>
                    <th>Prix</th>
                    <th>État</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $product)
                    <tr>
                        <td><img class="thumb" src="{{ $product->image_url }}" alt=""></td>
                        <td>
                            <strong>{{ $product->name }}</strong>
                            @if ($product->is_featured) <span class="badge badge--yellow">Mis en avant</span> @endif
                            @if ($product->is_new) <span class="badge badge--blue">New</span> @endif
                        </td>
                        <td>{{ $product->category->name }}</td>
                        <td>{{ $product->formatted_price }}</td>
                        <td>
                            @if ($product->is_available)
                                <span class="badge badge--green">Disponible</span>
                            @else
                                <span class="badge badge--red">Indisponible</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <a href="{{ route('admin.products.edit', $product) }}">Modifier</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}"
                                      data-confirm="Supprimer « {{ $product->name }} » ?">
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

    {{ $products->links() }}
@endsection
