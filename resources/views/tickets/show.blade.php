<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Détails du ticket</title>
</head>
<body style="font-family:Arial;background:#f4f6f9;padding:30px">
<h1>{{ $ticket->title }}</h1>

<p>{{ $ticket->description }}</p>
<p>Priorité : {{ $ticket->priority }}</p>
<p>Statut : {{ $ticket->status }}</p>

<h2>Modifier le statut</h2>

<form method="POST" action="{{ route('tickets.update', $ticket) }}">
    @csrf
    @method('PUT')

    <select name="status">
        <option value="new">Nouveau</option>
        <option value="in_progress">En cours</option>
        <option value="resolved">Résolu</option>
    </select>

    <button type="submit">Modifier</button>
</form>

<h2>Historique</h2>
@foreach($ticket->activities as $activity)
    <p>{{ $activity->message }} — {{ $activity->created_at }}</p>
@endforeach

<a href="{{ route('tickets.index') }}">Retour</a>
</body>
</html>