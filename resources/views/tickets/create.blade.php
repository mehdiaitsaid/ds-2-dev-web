@extends('layouts.app')

@section('content')
    <h1>Créer une demande</h1>

    @if ($errors->any())
        <div class="alert-err">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <label for="title">Titre</label>
        <input type="text" id="title" name="title" value="{{ old('title') }}">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>

        <label for="priority">Priorité</label>
        <select id="priority" name="priority">
            <option value="low" @selected(old('priority') === 'low')>Basse (low)</option>
            <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normale (normal)</option>
            <option value="high" @selected(old('priority') === 'high')>Haute (high)</option>
        </select>

        <button type="submit">Enregistrer</button>
    </form>
@endsection
