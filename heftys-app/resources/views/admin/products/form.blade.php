{{-- Même vue pour la création et la modification --}}
@extends('layouts.admin')

@php($editing = $product->exists)

@section('title', $editing ? 'Modifier '.$product->name : 'Nouveau produit')

@section('content')
    <div class="admin-head">
        <h1>{{ $editing ? 'Modifier « '.$product->name.' »' : 'Nouveau produit' }}</h1>
        <a href="{{ route('admin.products.index') }}" class="link-button">← Retour</a>
    </div>

    <form method="POST"
          action="{{ $editing ? route('admin.products.update', $product) : route('admin.products.store') }}"
          enctype="multipart/form-data"
          class="two-cols">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="card form-grid">
            <x-field name="name" label="Nom" :value="$product->name" required />

            <div class="form-grid form-grid--2">
                <div class="field">
                    <label for="category_id">Catégorie</label>
                    <select id="category_id" name="category_id" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="field-error">{{ $message }}</p>
                    @enderror
                </div>

                <x-field name="price" label="Prix (€)" inputmode="decimal" placeholder="9,90"
                         :value="$product->price ? number_format($product->price / 100, 2, ',', '') : null" required />
            </div>

            <x-field name="description" label="Description" type="textarea" :value="$product->description" />
        </div>

        <aside class="card form-grid">
            <div class="product-card__media" style="aspect-ratio: 4/3">
                <img src="{{ $product->image_url }}" alt="">
            </div>
            <x-field name="image" label="Image (PNG détouré conseillé, 2 Mo max)" type="file" accept="image/*" />

            <label class="checkbox"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $product->is_available))> Disponible à la commande</label>
            <label class="checkbox"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $product->is_featured))> Mis en avant sur l'accueil</label>
            <label class="checkbox"><input type="checkbox" name="is_new" value="1" @checked(old('is_new', $product->is_new))> Badge « New »</label>

            <button type="submit" class="btn btn--block"><span>{{ $editing ? 'Enregistrer' : 'Créer le produit' }}</span></button>
        </aside>
    </form>
@endsection
