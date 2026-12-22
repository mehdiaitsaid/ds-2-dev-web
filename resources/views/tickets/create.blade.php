@extends('layouts.app')

@section('content')

<a href="{{ route('tickets.index') }}"
   class="btn btn-outline-secondary mb-4">
    Retour
</a>

<h2 class="fw-bold">Nouvelle demande</h2>

<p class="text-secondary">
    Remplissez les informations de la demande.
</p>

<div class="card shadow-sm p-4">

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-semibold">Titre</label>

            <input type="text"
                   name="title"
                   value="{{ old('title') }}"
                   class="form-control @error('title') is-invalid @enderror"
                   placeholder="Titre de la demande">

            @error('title')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label fw-semibold">Description</label>

            <textarea name="description"
                      rows="5"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Décrivez votre problème">{{ old('description') }}</textarea>

            @error('description')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-4">
            <label class="form-label fw-semibold">Priorité</label>

            <select name="priority"
                    class="form-select @error('priority') is-invalid @enderror">

                <option value="">Sélectionner une priorité</option>

                <option value="low" @selected(old('priority') == 'low')>
                    Faible
                </option>

                <option value="normal" @selected(old('priority') == 'normal')>
                    Normale
                </option>

                <option value="high" @selected(old('priority') == 'high')>
                    Haute
                </option>

            </select>

            @error('priority')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary px-4">
            Créer la demande
        </button>

        <a href="{{ route('tickets.index') }}"
           class="btn btn-light">
            Annuler
        </a>

    </form>
</div>

@endsection