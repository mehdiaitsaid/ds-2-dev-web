<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail de la demande</title>
</head>
<body>
    <a href="{{ route('tickets.index') }}">← Retour à la liste</a>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <h1>{{ $ticket->title }}</h1>
    <p><strong>Description :</strong> {{ $ticket->description }}</p>
    <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
    <p><strong>Statut actuel :</strong> {{ $ticket->status }}</p>
    <p><strong>Créé le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

    <h3>Modifier le statut</h3>
    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')
        <select name="status">
            <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>Nouveau (new)</option>
            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>En cours (in_progress)</option>
            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Résolu (resolved)</option>
        </select>
        <button type="submit">Mettre à jour</button>
    </form>

    <hr>
    <h3>Historique des événements</h3>
    <ul>
        @forelse($ticket->activities as $activity)
            <li>{{ $activity->created_at->format('d/m/Y H:i:s') }} - {{ $activity->message }}</li>
        @empty
            <li>Aucune activité enregistrée (Lancez le worker si la demande vient d'être créée).</li>
        @endforelse
    </ul>
</body>
</html>