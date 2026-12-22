@extends('layouts.app')

@section('content')
    <h1>Nouvelle demande</h1>

    @if ($errors->any())
        <div class="alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST" novalidate>
        @csrf

        <div class="field">
            <label for="title">Titre</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}">
            @error('title')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
            @error('description')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <div class="field">
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
                <option value="low" {{ old('priority', 'normal') === 'low' ? 'selected' : '' }}>Basse</option>
                <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normale</option>
                <option value="high" {{ old('priority', 'normal') === 'high' ? 'selected' : '' }}>Haute</option>
            </select>
            @error('priority')
                <div class="error-text">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn">Enregistrer</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection