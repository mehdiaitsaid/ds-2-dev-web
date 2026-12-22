@extends('layouts.app')

@section('title', 'Liste des tickets')

@section('content')

<h1>Liste des demandes</h1>

<p style="color:#94a3b8">
    Consultez et suivez toutes les demandes de support.
</p>

<a href="{{ route('tickets.create') }}" class="button">
    + Nouvelle demande
</a>

<div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(270px,1fr));gap:18px;margin-top:25px">

    @forelse($tickets as $ticket)

        <div class="card" style="border-top:3px solid #2dd4bf">

            <h2>{{ $ticket->title }}</h2>

            <p style="color:#94a3b8">
                Créé le {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>

            <p>
                Priorité :
                <strong>{{ $ticket->priority }}</strong>
            </p>

            <p>
                Statut :
                <strong>{{ $ticket->status }}</strong>
            </p>

            <a href="{{ route('tickets.show', $ticket) }}" class="button">
                Voir les détails
            </a>

        </div>

    @empty

        <div class="card">
            <h3>Aucun ticket disponible</h3>
            <p>Commencez par créer une nouvelle demande.</p>
        </div>

    @endforelse

</div>

@endsection