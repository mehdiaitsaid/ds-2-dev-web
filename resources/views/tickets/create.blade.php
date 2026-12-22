@extends('layouts.app')

@section('title', 'Nouvelle demande — HelpDesk Express')

@section('content')
    <div class="page-header">
        <h1>Créer une demande de support</h1>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="card">
        @if ($errors->any())
            <div class="alert-error">
                <strong>Veuillez corriger les erreurs suivantes :</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('tickets.store') }}" novalidate>
            @csrf

            <div class="field">
                <label for="title">Titre</label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title') }}"
                    placeholder="Ex : Problème d'accès à la messagerie"
                >
                @error('title')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="priority">Priorité</label>
                <select id="priority" name="priority">
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                @error('priority')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea
                    id="description"
                    name="description"
                    placeholder="Décrivez précisément le problème rencontré..."
                >{{ old('description') }}</textarea>
                @error('description')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Envoyer la demande</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection