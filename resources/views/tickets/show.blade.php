<meta charset="utf-8">
<a href="{{ route('tickets.index') }}">Retour</a>
<h1>{{ $ticket->title }}</h1>
<p>{{ $ticket->description }}</p>
<p>Priorité : {{ $ticket->priority }}</p>

<form method="POST" action="{{ route('tickets.status', $ticket) }}">
    @csrf
    @method('PATCH')
    <select name="status">
        <option value="new" @selected($ticket->status == 'new')>Nouveau</option>
        <option value="in_progress" @selected($ticket->status == 'in_progress')>En cours</option>
        <option value="resolved" @selected($ticket->status == 'resolved')>Résolu</option>
    </select>
    <button>Modifier</button>
</form>

<h2>Historique</h2>
@foreach ($ticket->activities as $activity)
    <p>{{ $activity->created_at }} : {{ $activity->message }}</p>
@endforeach