@extends('layouts.app')

@section('content')

<h1>Liste des demandes</h1>

<a href="{{ route('tickets.create') }}" class="btn">
    + Créer une demande
</a>

@if($tickets->isEmpty())
    <p>Aucune demande pour le moment.</p>
@else
    @foreach($tickets as $ticket)
        <div class="ticket">
            <h3>{{ $ticket->title }}</h3>

            <p>
                <strong>Priorité :</strong>
                @if($ticket->priority == 'low')
                    Faible
                @elseif($ticket->priority == 'normal')
                    Normale
                @elseif($ticket->priority == 'high')
                    Élevée
                @endif
            </p>

            <p>
                <strong>Statut :</strong>
                @if($ticket->status == 'new')
                    Nouveau
                @elseif($ticket->status == 'in_progress')
                    En cours
                @elseif($ticket->status == 'resolved')
                    Résolu
                @endif
            </p>

            <p>
                <strong>Date de création :</strong>
                {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>

            <a href="{{ route('tickets.show', $ticket) }}">
                Voir les détails
            </a>
        </div>
    @endforeach
@endif

@endsection
