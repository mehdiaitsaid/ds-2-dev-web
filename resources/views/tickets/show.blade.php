@extends('layout')

@section('content')
<div class="card">
    <h1>{{ $ticket->title }}</h1>
    <span class="badge {{ $ticket->priority }}">Priorité : {{ ['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute'][$ticket->priority] }}</span>
    <span class="badge {{ $ticket->status }}">{{ ['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'][$ticket->status] }}</span>
    <p>{{ $ticket->description }}</p>
    <small>Créée le {{ $ticket->created_at->format('d/m/Y H:i') }}</small>

    <form method="POST" action="{{ route('tickets.status', $ticket) }}">
        @csrf
        @method('PATCH')
        <label for="status">Statut</label>
        <select id="status" name="status">
            @foreach (['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'] as $value => $label)
                <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <button class="btn">Mettre à jour</button>
    </form>
</div>

<div class="card">
    <h2>Historique</h2>
    @forelse ($ticket->activities as $activity)
        <p class="timeline">{{ $activity->message }}<br><small>{{ $activity->created_at->format('d/m/Y H:i') }}</small></p>
    @empty
        <p>Aucun événement pour le moment.</p>
    @endforelse
</div>
@endsection