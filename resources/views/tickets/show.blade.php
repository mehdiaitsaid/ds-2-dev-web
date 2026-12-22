@extends('layouts.app')

@section('content')
    <h2>{{ $ticket->title }}</h2>
    <p>{{ $ticket->description }}</p>
    <p>Priorité : {{ ['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute'][$ticket->priority] }}</p>
    <p>Créée le : {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

    <form method="POST" action="{{ route('tickets.status', $ticket) }}">
        @csrf
        @method('PATCH')

        <label>Statut</label>
        <select name="status">
            <option value="new" @selected($ticket->status === 'new')>Nouveau</option>
            <option value="in_progress" @selected($ticket->status === 'in_progress')>En cours</option>
            <option value="resolved" @selected($ticket->status === 'resolved')>Résolu</option>
        </select>

        <button type="submit">Modifier le statut</button>
    </form>

    <h3>Historique</h3>
    <ul>
        @forelse ($ticket->activities as $activity)
            <li>{{ $activity->created_at->format('d/m/Y H:i') }} : {{ $activity->message }}</li>
        @empty
            <li>Aucun événement.</li>
        @endforelse
    </ul>
@endsection