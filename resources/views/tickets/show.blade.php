<h1>{{ $ticket->title }}</h1>

<p>Description: {{ $ticket->description }}</p>
<p>Priorité: {{ $ticket->priority }}</p>
<p>Statut: {{ $ticket->status }}</p>

<h2>Modifier le statut</h2>

<form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST">
    @csrf
    @method('PATCH')

    <select name="status">
        <option value="new">Nouveau</option>
        <option value="in_progress">En cours</option>
        <option value="resolved">Résolu</option>
    </select>

    <button type="submit">Modifier</button>
</form>

<h2>Historique</h2>

@forelse($ticket->activities as $activity)
    <p>
        {{ $activity->message }}
        - {{ $activity->created_at }}
    </p>
@empty
    <p>Aucune activité pour le moment.</p>
@endforelse

<a href="{{ route('tickets.index') }}">Retour</a>