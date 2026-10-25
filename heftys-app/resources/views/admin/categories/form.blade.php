@extends('layouts.admin')

@php($editing = $category->exists)

@section('title', $editing ? 'Modifier '.$category->name : 'Nouvelle catégorie')

@section('content')
    <div class="admin-head">
        <h1>{{ $editing ? 'Modifier « '.$category->name.' »' : 'Nouvelle catégorie' }}</h1>
        <a href="{{ route('admin.categories.index') }}" class="link-button">← Retour</a>
    </div>

    <form method="POST"
          action="{{ $editing ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
          class="card form-grid" style="max-width: 520px">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-field name="name" label="Nom" :value="$category->name" required />
        @error('slug')
            <p class="field-error">{{ $message }}</p>
        @enderror
        <x-field name="position" label="Position dans la carte" type="number" min="0" :value="$category->position ?? 0" required />

        <button type="submit" class="btn"><span>Enregistrer</span></button>
    </form>
@endsection
