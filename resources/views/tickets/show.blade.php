@extends('layouts.app')

@section('title', 'Détails du ticket')

@section('content')

<a href="{{ route('tickets.index') }}" style="color:#2dd4bf;text-decoration:none">
    ← Retour aux tickets
</a>

<div class="card" style="margin-top:20px">

    <h1>{{ $ticket->title }}</h1>

    <p>
        <strong>Priorité :</strong>
        {{ $ticket->priority }}
    </p>

    <p>
        <strong>Statut actuel :</strong>
        {{ $ticket->status }}
    </p>

    <p style="color:#94a3b8">
        Créé le {{ $ticket->created_at->format('d/m/Y à H:i') }}
    </p>

    <hr style="border-color:#334155">

    <h2>Description</h2>
    <p>{{ $ticket->description }}</p>

    <hr style="border-color:#334155">

    <h2>Modifier le statut</h2>

    <form method="POST" action="{{ route('tickets.status.update', $ticket) }}">
        @csrf
        @method('PATCH')

        <select name="status" required>
            <option value="Nouveau" @selected($ticket->status === 'Nouveau')>Nouveau</option>
            <option value="En cours" @selected($ticket->status === 'En cours')>En cours</option>
            <option value="Résolu" @selected($ticket->status === 'Résolu')>Résolu</option>
        </select>

        <button type="submit" class="button">
            Mettre à jour
        </button>
    </form>

    <hr style="border-color:#334155">

    <h2>Historique des activités</h2>

    @forelse($ticket->activities as $activity)

        <div class="card" style="background:#0f172a;border-left:3px solid #2dd4bf">
            <strong>{{ $activity->action }}</strong>

            <p>{{ $activity->description }}</p>

            <small style="color:#94a3b8">
                {{ $activity->created_at->format('d/m/Y à H:i') }}
            </small>
        </div>

    @empty

        <p style="color:#94a3b8">
            Aucune activité enregistrée pour ce ticket.
        </p>

    @endforelse

</div>

@endsection