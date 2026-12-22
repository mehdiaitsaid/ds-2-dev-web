@extends('layouts.app')

@section('content')
    <h1>Créer une demande</h1>

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div>
            <label>Titre</label><br>
            <input type="text" name="title" value="{{ old('title') }}">
        </div>
        <div>
            <label>Description</label><br>
            <textarea name="description">{{ old('description') }}</textarea>
        </div>
        <div>
            <label>Priorité</label><br>
            <select name="priority">
                <option value="low" @selected(old('priority') === 'low')>Basse (low)</option>
                <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normale (normal)</option>
                <option value="high" @selected(old('priority') === 'high')>Haute (high)</option>
            </select>
        </div>
        <br>
        <button type="submit">Enregistrer</button>
    </form>
@endsection
