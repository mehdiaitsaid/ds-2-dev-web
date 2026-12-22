@extends('layouts.app', ['title' => $ticket->title . ' — HelpDesk Express'])

@section('content')
    <div class="card">
        <a href="{{ route('tickets.index') }}">← Retour à la liste</a>
        <h1 style="margin-top: 0.75rem;">{{ $ticket->title }}</h1>
        <p>
            <strong>Priorité :</strong> <span class="badge">{{ $ticket->priority_label }}</span>
            &nbsp;|&nbsp;
            <strong>Statut actuel :</strong> <span class="badge">{{ $ticket->status_label }}</span>
            &nbsp;|&nbsp;
            <strong>Créée le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}
        </p>
        <p style="white-space: pre-line;">{{ $ticket->description }}</p>

        <form method="POST" action="{{ route('tickets.status.update', $ticket) }}" style="margin-top: 1.5rem; display: flex; gap: 0.75rem; align-items: end;">
            @csrf
            @method('PATCH')

            <div class="field" style="margin-bottom: 0; min-width: 220px;">
                <label for="status">Modifier le statut</label>
                <select id="status" name="status">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($ticket->status === $value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn">Mettre à jour</button>
        </form>
    </div>

    <div class="card">
        <h2>Historique des activités</h2>

        @if ($ticket->activities->isEmpty())
            <p>Aucune activité enregistrée pour le moment (en attente du worker de file d’attente).</p>
        @else
            <ul>
                @foreach ($ticket->activities as $activity)
                    <li style="margin-bottom: 0.5rem;">
                        <strong>{{ $activity->created_at?->format('d/m/Y H:i:s') }}</strong> — {{ $activity->message }}
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
@endsection