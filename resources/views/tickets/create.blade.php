@extends('layouts.app', ['title' => 'Nouvelle demande — HelpDesk Express'])

@section('content')
    <div class="card">
        <h1>Créer une demande de support</h1>

        <form method="POST" action="{{ route('tickets.store') }}">
            @csrf

            <div class="field">
                <label for="title">Titre</label>
                <input id="title" name="title" type="text" value="{{ old('title') }}" required>
            </div>

            <div class="field">
                <label for="priority">Priorité</label>
                <select id="priority" name="priority" required>
                    @foreach ($priorities as $value => $label)
                        <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5" required>{{ old('description') }}</textarea>
            </div>

            <button type="submit" class="btn">Enregistrer la demande</button>
            <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
@endsection