<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail de la demande</title>
</head>
<body>
    <h1>{{ $ticket->titre }}</h1>
    <p><a href="{{ route('tickets.index') }}">Retour à la liste</a></p>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <p><strong>Description :</strong> {{ $ticket->description }}</p>
    <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
    <p><strong>Statut actuel :</strong> {{ $ticket->status }}</p>
    <p><strong>Date de création :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

    <hr>

    <h2>Modifier le statut</h2>
    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <select name="status">
            <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>Nouveau</option>
            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>En cours</option>
            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Résolu</option>
        </select>

        <button type="submit">Mettre à jour</button>
    </form>

    <hr>

    <h2>Historique des activités</h2>
    <ul>
        @forelse($ticket->activities as $activity)
            <li>{{ $activity->message }} ({{ $activity->created_at->format('d/m/Y H:i') }})</li>
        @empty
            <li>Aucune activité pour le moment.</li>
        @endforelse
    </ul>
</body>
</html>