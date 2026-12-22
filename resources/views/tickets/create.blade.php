@extends('layouts.app')

@section('title', 'Créer un ticket')

@section('content')

<h1>Nouvelle demande de support</h1>

<p style="color:#94a3b8">
    Remplissez le formulaire pour soumettre votre demande.
</p>

<div class="card" style="max-width:750px">

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <label for="title">Titre du ticket</label>
        <input
            type="text"
            id="title"
            name="title"
            value="{{ old('title') }}"
            placeholder="Exemple : Problème de connexion"
            maxlength="255"
            required
        >

        <label for="description">Description du problème</label>
        <textarea
            id="description"
            name="description"
            rows="6"
            placeholder="Décrivez votre problème..."
            required
        >{{ old('description') }}</textarea>

        <label for="priority">Niveau de priorité</label>
        <select id="priority" name="priority" required>
            <option value="Low">Faible</option>
            <option value="Medium" selected>Normale</option>
            <option value="High">Élevée</option>
        </select>

        <div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:20px">

            <button type="submit" class="button">
                Créer le ticket
            </button>

            <a href="{{ route('tickets.index') }}" class="button"
               style="background:transparent;color:#2dd4bf;border:1px solid #2dd4bf">
                Annuler
            </a>

        </div>
    </form>

</div>

@endsection