
@extends('layouts.app')

@section('title', 'Créer une demande')

@section('content')

<div class="card">

    <h2>Créer une nouvelle demande</h2>

    <form action="{{ route('tickets.store') }}" method="POST">

        @csrf

        <label>Titre</label>

        <input
            type="text"
            name="title"
            value="{{ old('title') }}"
            placeholder="Saisir le titre"
        >

        @error('title')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Description</label>

        <textarea
            name="description"
            rows="5"
            placeholder="Décrire votre problème"
        >{{ old('description') }}</textarea>

        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Priorité</label>

        <select name="priority">

            <option value="">Choisir une priorité</option>

            <option value="low">Faible</option>
            <option value="normal">Normale</option>
            <option value="high">Élevée</option>

        </select>

        @error('priority')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">
            Envoyer la demande
        </button>

        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">
            Annuler
        </a>

    </form>

</div>

@endsection
