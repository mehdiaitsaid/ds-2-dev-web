@extends('layout')

@section('content')
<div class="card">
    <h1>Nouvelle demande</h1>
    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf
        <label for="title">Titre</label>
        <input class="full" id="title" name="title" value="{{ old('title') }}">

        <label for="description">Description</label>
        <textarea class="full" id="description" name="description" rows="6">{{ old('description') }}</textarea>

        <label for="priority">Priorité</label>
        <select class="full" id="priority" name="priority">
            @foreach (['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute'] as $value => $label)
                <option value="{{ $value }}" @selected(old('priority', 'normal') === $value)>{{ $label }}</option>
            @endforeach
        </select>

        <p><button class="btn">Créer la demande</button></p>
    </form>
</div>
@endsection