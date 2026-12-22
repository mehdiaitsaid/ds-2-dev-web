@extends('layouts.app')

@section('content')
    <h1>{{ $ticket->title }}</h1>

    <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
    <p><strong>Statut actuel :</strong> {{ $ticket->status }}</p>
    <p><strong>Date de création :</strong> {{ $ticket->created_at?->format('Y-m-d H:i') }}</p>
    <p><strong>Description :</strong><br>{{ $ticket->description }}</p>

    <hr>

    <h2>Modifier le statut</h2>
    <form action="{{ route('tickets.status', $ticket) }}" method="POST">
        @csrf
        @method('PATCH')

        <select name="status">
            <option value="new" @selected($ticket->status === 'new')>Nouveau (new)</option>
            <option value="in_progress" @selected($ticket->status === 'in_progress')>En cours (in_progress)</option>
            <option value="resolved" @selected($ticket->status === 'resolved')>Résolu (resolved)</option>
        </select>

        <button type="submit">Mettre à jour</button>
    </form>

    <hr>

    <h2>Historique des activités</h2>
    <ul>
        @forelse ($ticket->activities as $activity)
            <li>
                {{ $activity->message }}
                <small>({{ $activity->created_at }})</small>
            </li>
        @empty
            <li>Aucune activité enregistrée pour le moment. (Lancez <code>php artisan queue:work</code>)</li>
        @endforelse
    </ul>
@endsection
