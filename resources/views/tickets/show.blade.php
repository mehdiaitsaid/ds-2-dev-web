<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du Ticket</title>
</head>
<body>

    <h1>Détails du Ticket</h1>

    <h3>{{ $ticket->title }}</h3>

    <p>Description : {{ $ticket->description }}</p>
    <p>Priorité : {{ $ticket->priority }}</p>
    <p>Statut : {{ $ticket->status }}</p>

    <hr>

    <h2>Historique des activités</h2>

    @forelse($ticket->activities as $activity)
        <p>{{ $activity->activity }}</p>
    @empty
        <p>Aucune activité pour le moment.</p>
    @endforelse

    <br>

    <a href="{{ route('tickets.edit', $ticket->id) }}">Modifier le statut</a>

    <br><br>

    <a href="{{ route('tickets.index') }}">Retour à la liste</a>

</body>
</html>