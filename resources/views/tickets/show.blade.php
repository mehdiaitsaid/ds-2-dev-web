<a href="{{ route('tickets.index') }}">Retour</a>

<h1>{{ $ticket->title }}</h1>
<p>{{ $ticket->description }}</p>
<p>Priorité : {{ $ticket->priority }}</p>
<p>Créée le : {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

@error('status') <p>{{ $message }}</p> @enderror

<form method="POST" action="{{ route('tickets.update', $ticket) }}">
    @csrf
    @method('PATCH')
    <select name="status">
        @foreach (['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'] as $value => $label)
            <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
        @endforeach
    </select>
    <button>Modifier le statut</button>
</form>
<h2>Historique</h2>
<ul>
    @forelse ($ticket->activities as $activity)
        <li>{{ $activity->created_at->format('d/m/Y H:i') }} : {{ $activity->message }}</li>
    @empty
        <li>Aucun événement.</li>
    @endforelse
</ul>