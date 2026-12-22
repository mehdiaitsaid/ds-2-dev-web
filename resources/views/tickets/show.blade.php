@extends('layouts.app')

@section('title', $ticket->title)
@section('page-class', 'page--detail')

@section('content')
    <a class="back-link" href="{{ route('tickets.index') }}">← Retour à la liste</a>
    <h2>{{ $ticket->title }}</h2>

    <section class="card ticket-card" aria-label="Détails de la demande">
        <div class="ticket-meta">
            <span class="status status--{{ $ticket->status }}">{{ \App\Models\Ticket::STATUSES[$ticket->status] }}</span>
            <span>Priorité : {{ strtolower(\App\Models\Ticket::PRIORITIES[$ticket->priority]) }}</span>
            <span>Créée le {{ $ticket->created_at->format('d/m/Y à H:i') }}</span>
        </div>
        @if ($ticket->description)
            <p class="ticket-description">{{ $ticket->description }}</p>
        @endif
    </section>

    <section class="card status-card" aria-label="Modifier le statut">
        <form class="status-form" method="POST" action="{{ route('tickets.status', $ticket) }}">
            @csrf
            @method('PATCH')

            <label for="status">Statut</label>
            <select id="status" name="status">
                @foreach (\App\Models\Ticket::STATUSES as $value => $label)
                    <option value="{{ $value }}" @selected($ticket->status === $value)>{{ $label }}</option>
                @endforeach
            </select>

            <button class="button" type="submit">Mettre à jour</button>
        </form>
    </section>

    <section class="card history-card">
        <h3>Historique</h3>
        <ul class="history-list">
            @forelse ($ticket->activities as $activity)
                <li>
                    {{ $activity->message }}
                    <span class="history-date">{{ $activity->created_at->format('d/m/Y à H:i') }}</span>
                </li>
            @empty
                <li>Aucun événement pour le moment.</li>
            @endforelse
        </ul>
    </section>
@endsection
