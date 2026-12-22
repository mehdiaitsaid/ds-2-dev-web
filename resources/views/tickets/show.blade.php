```blade
@extends('layouts.app')

@section('title', 'Détail de la demande')

@section('content')

<div class="card">

    <h2>Détails de la demande</h2>

    <p><strong>Numéro :</strong> {{ $ticket->id }}</p>

    <p><strong>Titre :</strong> {{ $ticket->title }}</p>

    <p><strong>Description :</strong></p>
    <p>{{ $ticket->description }}</p>

    <p>
        <strong>Priorité :</strong>
        <span class="badge priority-{{ $ticket->priority }}">
            {{ ucfirst($ticket->priority) }}
        </span>
    </p>

    <p>
        <strong>Statut :</strong>
        <span class="badge status-{{ $ticket->status }}">
            @if($ticket->status == 'new')
                Nouveau
            @elseif($ticket->status == 'in_progress')
                En cours
            @else
                Résolu
            @endif
        </span>
    </p>

    <p>
        <strong>Date :</strong>
        {{ $ticket->created_at->format('d/m/Y H:i') }}
    </p>

</div>

<div class="card">

    <h3>Modifier le statut</h3>

    <form
        action="{{ route('tickets.updateStatus', $ticket->id) }}"
        method="POST"
    >

        @csrf
        @method('PATCH')

        <select name="status">

            <option value="new"
                {{ $ticket->status == 'new' ? 'selected' : '' }}>
                Nouveau
            </option>

            <option value="in_progress"
                {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
                En cours
            </option>

            <option value="resolved"
                {{ $ticket->status == 'resolved' ? 'selected' : '' }}>
                Résolu
            </option>

        </select>

        @error('status')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit">
            Modifier le statut
        </button>

    </form>

</div>

<div class="card">

    <h3>Historique des activités</h3>

    @forelse($ticket->activities as $activity)

        <div class="activity">

            <p>{{ $activity->message }}</p>

            <small>
                {{ $activity->created_at->format('d/m/Y H:i:s') }}
            </small>

        </div>

    @empty

        <p>Aucune activité enregistrée pour cette demande.</p>

    @endforelse

</div>

<a href="{{ route('tickets.index') }}" class="btn btn-secondary">
    Retour à la liste
</a>

@endsection
```