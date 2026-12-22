<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express - Détail de la demande</title>
</head>
<body>
    <h1>Détail de la demande</h1>
    <a href="{{ route('demandes') }}">← Retour à la liste</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <div style="margin-top: 15px;">
        <p><strong>Titre :</strong> {{ $ticket->title }}</p>
        <p><strong>Description :</strong> {{ $ticket->description }}</p>
        <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
        <p><strong>Statut actuel :</strong> {{ $ticket->status }}</p>
        <p><strong>Date de création :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
    </div>

    <hr>

    <h2>Modifier le statut</h2>
    <form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST">
        @csrf
        @method('PATCH')
        <select name="status">
            <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>Nouveau (new)</option>
            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>En cours (in_progress)</option>
            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Résolu (resolved)</option>
        </select>
        <button type="submit">Mettre à jour</button>
    </form>

    <hr>

    <h2>Historique des activités</h2>
    <ul>
        @forelse($ticket->activities as $activity)
            <li>{{ $activity->message }} — <small>{{ $activity->created_at->format('d/m/Y H:i:s') }}</small></li>
        @empty
            <li>Aucune activité enregistrée pour le moment.</li>
        @endforelse
    </ul>
</body>
</html>