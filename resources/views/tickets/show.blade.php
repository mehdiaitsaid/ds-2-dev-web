@extends('layouts.app')

@section('title', 'Demande #' . $ticket->id . ' — HelpDesk Express')

@section('content')
    <div class="page-header">
        <h1>Demande #{{ $ticket->id }} — {{ $ticket->title }}</h1>
        <a href="{{ route('tickets.index') }}" class="btn btn-secondary">← Retour à la liste</a>
    </div>

    <div class="card">
        <div class="meta">
            <span>
                <strong>Priorité :</strong>
                <span class="badge badge-{{ $ticket->priority }}">{{ $ticket->priorityLabel() }}</span>
            </span>
            <span>
                <strong>Statut :</strong>
                <span class="badge badge-{{ $ticket->status }}">{{ $ticket->statusLabel() }}</span>
            </span>
            <span><strong>Créée le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</span>
            <span><strong>Mise à jour :</strong> {{ $ticket->updated_at->format('d/m/Y H:i') }}</span>
        </div>

        <h2>Description</h2>
        <div class="description">{{ $ticket->description }}</div>
    </div>

    <div class="card">
        <h2>Modifier le statut</h2>

        <form method="POST" action="{{ route('tickets.status', $ticket) }}" class="status-form">
            @csrf
            @method('PATCH')

            <label for="status">Nouveau statut :</label>
            <select id="status" name="status">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(old('status', $ticket->status) === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
        </form>

        @error('status')
            <div class="error-text">{{ $message }}</div>
        @enderror
    </div>

    <div class="card">
        <h2>Historique des activités</h2>

        @forelse ($ticket->activities as $activity)
            @if ($loop->first)
                <ul class="timeline">
            @endif

            <li>
                {{ $activity->message }}
                <small>{{ $activity->created_at->format('d/m/Y H:i:s') }}</small>
            </li>

            @if ($loop->last)
                </ul>
            @endif
        @empty
            <p class="muted">
                Aucune activité enregistrée pour le moment.
                Si la demande vient d'être créée, exécutez le worker
                (<code>php artisan queue:work</code>) puis actualisez cette page.
            </p>
        @endforelse
    </div>
@endsection