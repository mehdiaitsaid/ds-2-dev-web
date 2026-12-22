@extends('layout')

@section('content')
    <h2>Nouvelle demande</h2>

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <label>Titre</label>
        <input type="text" name="title" value="{{ old('title') }}">

        <label>Description</label>
        <textarea name="description" rows="5">{{ old('description') }}</textarea>

        <label>Priorité</label>
        <select name="priority">
            <option value="low" @selected(old('priority') == 'low')>Basse</option>
            <option value="normal" @selected(old('priority', 'normal') == 'normal')>Normale</option>
            <option value="high" @selected(old('priority') == 'high')>Haute</option>
        </select>

        <button type="submit">Créer</button>
    </form>
@endsection
