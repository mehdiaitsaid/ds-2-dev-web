@extends('layouts.app')

@section('content')

<h1>Créer une demande</h1>

<form action="{{ route('tickets.store') }}" method="POST">
    @csrf

    <label>Titre</label>
    <input type="text" name="title" value="{{ old('title') }}">

    @error('title')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Description</label>
    <textarea name="description" rows="5">{{ old('description') }}</textarea>

    @error('description')
        <p class="error">{{ $message }}</p>
    @enderror

    <label>Priorité</label>
    <select name="priority">
        <option value="low">Faible</option>
        <option value="normal" selected>Normale</option>
        <option value="high">Élevée</option>
    </select>

    @error('priority')
        <p class="error">{{ $message }}</p>
    @enderror

    <button type="submit" class="btn">Envoyer la demande</button>
</form>

<a href="{{ route('tickets.index') }}">Retour aux demandes</a>

@endsection
