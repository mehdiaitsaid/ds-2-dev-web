@extends('layouts.app')

@section('content')
    <h1>{{ $ticket->title }}</h1>
    <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
    <p><strong>Statut :</strong> {{ $ticket->status }}</p>
    <p><strong>Créée le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
    <p>{{ $ticket->description }}</p>

    <form action="{{ route('tickets.status.update', $ticket) }}" method="POST">
        @csrf
        @method('PATCH')
        <label>Modifier le statut :</label>
        <select name="status">
            <option value="new" @selected($ticket->status === 'new')>Nouveau (new)</option>
            <option value="in_progress" @selected($ticket->status === 'in_progress')>En cours (in_progress)</option>
            <option value="resolved" @selected($ticket->status === 'resolved')>Résolu (resolved)</option>
        </select>
        <button type="submit">Mettre à jour</button>
    </form>

    <h2>Historique</h2>
    <ul>
        @forelse ($ticket->activities as $activity)
            <li>[{{ $activity->created_at }}] {{ $activity->message }}</li>
        @empty
            <li>Aucune activité pour le moment (en attente du worker).</li>
        @endforelse
    </ul>
@endsection
