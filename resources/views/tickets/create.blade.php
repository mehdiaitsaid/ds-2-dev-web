@extends('layouts.app')

@section('title', 'Nouvelle demande')
@section('page-class', 'page--form')

@section('content')
    <h2>Nouvelle demande</h2>

    <div class="card form-card">
        @if ($errors->any())
            <p class="validation-summary" role="alert">Veuillez corriger les erreurs ci-dessous.</p>
        @endif

        <form method="POST" action="{{ route('tickets.store') }}" novalidate>
            @csrf

            <div class="field">
                <label for="title">Titre</label>
                <input type="text" id="title" name="title" value="{{ old('title') }}" @if ($errors->has('title')) aria-invalid="true" @endif>
                @error('title') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="4" @if ($errors->has('description')) aria-invalid="true" @endif>{{ old('description') }}</textarea>
                @error('description') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="field">
                <label for="priority">Priorité</label>
                <select id="priority" name="priority" @if ($errors->has('priority')) aria-invalid="true" @endif>
                    @foreach (\App\Models\Ticket::PRIORITIES as $value => $label)
                        <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('priority') <p class="error">{{ $message }}</p> @enderror
            </div>

            <div class="form-actions">
                <button class="button" type="submit">Créer la demande</button>
                <a class="cancel-link" href="{{ route('tickets.index') }}">Annuler</a>
            </div>
        </form>
    </div>
@endsection
