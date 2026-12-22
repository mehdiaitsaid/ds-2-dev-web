@extends('layouts.app')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>{{ $ticket->title }}</h1>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>

    <div class="card">
        <p><strong>Priorité :</strong>
            <span class="badge">
                {{ match ($ticket->priority) {
                    'low' => 'Basse',
                    'normal' => 'Normale',
                    'high' => 'Haute',
                    default => $ticket->priority,
                } }}
            </span>
        </p>
        <p><strong>Statut :</strong>
            <span class="badge">
                {{ match ($ticket->status) {
                    'new' => 'Nouveau',
                    'in_progress' => 'En cours',
                    'resolved' => 'Résolu',
                    default => $ticket->status,
                } }}
            </span>
        </p>
        <p><strong>Créée le :</strong> {{ $ticket->created_at?->format('d/m/Y H:i') }}</p>
        <p><strong>Description :</strong></p>
        <p>{{ $ticket->description }}</p>
    </div>

    <div class="card">
        <h2>Modifier le statut</h2>
        <form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST" class="inline-form">
            @csrf
            @method('PATCH')
            <select name="status">
                <option value="new" {{ $ticket->status === 'new' ? 'selected' : '' }}>Nouveau</option>
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Résolu</option>
            </select>
            <button type="submit" class="btn">Mettre à jour</button>
        </form>
        @error('status')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="card">
        <h2>Historique des événements</h2>
        @if ($ticket->activities->isEmpty())
            <p>Aucune activité enregistrée pour le moment.</p>
        @else
            <ul class="activities">
                @foreach ($ticket->activities as $activity)
                    <li>
                        <strong>{{ $activity->created_at?->format('d/m/Y H:i') }} :</strong>
                        {{ $activity->message }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection