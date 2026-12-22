@extends('tickets.layout')

@section('title', 'Détails du ticket - HelpDesk Express')

@section('content')

<style>
    .details-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .details-grid {
        display: grid;
        grid-template-columns: 1.5fr 1fr;
        gap: 20px;
        align-items: start;
    }

    .info-card {
        background: white;
        border: 1px solid #e5eaf1;
        border-radius: 13px;
        padding: 25px;
        box-shadow: 0 4px 15px rgba(20, 43, 74, 0.04);
        margin-bottom: 20px;
    }

    .info-card h3 {
        color: #142b4a;
        margin-top: 0;
        margin-bottom: 20px;
        font-size: 18px;
    }

    .ticket-title {
        color: #142b4a;
        font-size: 23px;
        margin: 0 0 15px;
    }

    .description {
        color: #526176;
        line-height: 1.8;
        padding: 15px;
        background: #f8faff;
        border-radius: 8px;
        margin: 20px 0;
    }

    .info-row {
        display: flex;
        justify-content: space-between;
        padding: 14px 0;
        border-bottom: 1px solid #edf0f5;
        gap: 12px;
    }

    .info-row:last-child {
        border-bottom: none;
    }

    .info-label {
        color: #64748b;
        font-size: 14px;
    }

    .info-value {
        font-weight: bold;
        color: #263247;
        text-align: right;
    }

    .status-new {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-progress {
        background: #fef3c7;
        color: #92400e;
    }

    .status-resolved {
        background: #dcfce7;
        color: #166534;
    }

    .activity-item {
        border-left: 3px solid #2563eb;
        padding: 12px 15px;
        margin: 18px 0;
        background: #f8faff;
        border-radius: 0 8px 8px 0;
    }

    .activity-item p {
        margin: 0 0 8px;
        color: #334155;
    }

    .empty-activity {
        padding: 20px;
        text-align: center;
        background: #f8faff;
        border-radius: 8px;
        color: #64748b;
    }

    @media(max-width: 750px) {
        .details-grid {
            grid-template-columns: 1fr;
        }

        .details-header {
            align-items: flex-start;
            flex-direction: column;
        }
    }
</style>

<div class="details-header">
    <div>
        <h1>Détails du ticket</h1>
        <p class="muted">Consultez les informations et gérez cette demande.</p>
    </div>

    <a class="btn secondary" href="{{ route('tickets.index') }}">
        ← Retour à la liste
    </a>
</div>

<div class="details-grid">

    <div>

        <div class="info-card">

            <h3>Informations générales</h3>

            <h2 class="ticket-title">{{ $ticket->title }}</h2>

            <p class="description">
                {{ $ticket->description }}
            </p>

            <div class="info-row">
                <span class="info-label">Priorité</span>

                <span class="badge {{ $ticket->priority }}">
                    {{ ucfirst($ticket->priority) }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Date de création</span>

                <span class="info-value">
                    {{ \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i') }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Date de modification</span>

                <span class="info-value">
                    {{ $ticket->updated_at->format('d/m/Y H:i') }}
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Statut actuel</span>

                <span>
                    @if($ticket->status === 'new')
                        <span class="badge status-new">New</span>
                    @elseif($ticket->status === 'in_progress')
                        <span class="badge status-progress">In progress</span>
                    @else
                        <span class="badge status-resolved">Resolved</span>
                    @endif
                </span>
            </div>

            <div class="info-row">
                <span class="info-label">Numéro du ticket</span>
                <span class="info-value">#{{ $ticket->id }}</span>
            </div>

        </div>

        <div class="info-card">

            <h3>Historique des activités</h3>

            @forelse($ticket->activities as $activity)

                <div class="activity-item">

                    <p>{{ $activity->message }}</p>

                    <small class="muted">
                        {{ \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i:s') }}
                    </small>

                </div>

            @empty

                <div class="empty-activity">
                    Aucune activité pour le moment.
                    <br>
                    <small>Le Job sera traité par le Queue Worker.</small>
                </div>

            @endforelse

        </div>

    </div>

    <div>

        <div class="info-card">

            <h3>Modifier le statut</h3>

            <p class="muted">
                Sélectionnez le nouveau statut de cette demande.
            </p>

            <form method="POST" action="{{ route('tickets.status', $ticket) }}">

                @csrf
                @method('PATCH')

                <label for="status">Nouveau statut</label>

                <select name="status" id="status">

                    <option value="new" @selected($ticket->status === 'new')>
                        New
                    </option>

                    <option value="in_progress" @selected($ticket->status === 'in_progress')>
                        In progress
                    </option>

                    <option value="resolved" @selected($ticket->status === 'resolved')>
                        Resolved
                    </option>

                </select>

                <br><br>

                <button class="btn" type="submit" style="width:100%">
                    Mettre à jour le statut
                </button>

            </form>

        </div>

    </div>

</div>

@endsection