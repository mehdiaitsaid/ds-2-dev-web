@extends('layouts.app')

@section('content')

<h1>Détails de la demande</h1>

<h2>{{ $ticket->title }}</h2>

<p><strong>Description :</strong></p>
<p>{{ $ticket->description }}</p>

<p>
    <strong>Priorité :</strong>
    @if($ticket->priority == 'low')
        Faible
    @elseif($ticket->priority == 'normal')
        Normale
    @else
        Élevée
    @endif
</p>

<p>
    <strong>Statut :</strong>
    @if($ticket->status == 'new')
        Nouveau
    @elseif($ticket->status == 'in_progress')
        En cours
    @else
        Résolu
    @endif
</p>

<hr>

<h3>Modifier le statut</h3>

<form action="{{ route('tickets.update', $ticket) }}" method="POST">
    @csrf
    @method('PUT')

    <select name="status">
        <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>
            Nouveau
        </option>

        <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
            En cours
        </option>

        <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>
            Résolu
        </option>
    </select>

    <button type="submit" class="btn">Modifier le statut</button>
</form>

<hr>

<h3>Historique des activités</h3>

@if($ticket->activities->isEmpty())
    <p>Aucune activité enregistrée.</p>
@else
    @foreach($ticket->activities as $activity)
        <div class="ticket">
            <p>{{ $activity->message }}</p>
            <small>{{ $activity->created_at->format('d/m/Y H:i') }}</small>
        </div>
    @endforeach
@endif

<a href="{{ route('tickets.index') }}">← Retour aux demandes</a>

@endsection
