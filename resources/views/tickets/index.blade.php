@extends('layout')

@section('content')
<div class="head">
    <h1>Tableau des demandes</h1>
    <a class="btn" href="{{ route('tickets.create') }}">+ Nouvelle demande</a>
</div>

<div class="stats">
    <div class="stat">Total <b>{{ $tickets->count() }}</b></div>
    <div class="stat">Nouveaux <b>{{ $tickets->where('status', 'new')->count() }}</b></div>
    <div class="stat">En cours <b>{{ $tickets->where('status', 'in_progress')->count() }}</b></div>
    <div class="stat">Résolus <b>{{ $tickets->where('status', 'resolved')->count() }}</b></div>
</div>

<div class="card">
    <table>
        <tr><th>Titre</th><th>Priorité</th><th>Statut</th><th>Créée le</th></tr>
        @forelse ($tickets as $ticket)
            <tr>
                <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                <td><span class="badge {{ $ticket->priority }}">{{ ['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute'][$ticket->priority] }}</span></td>
                <td><span class="badge {{ $ticket->status }}">{{ ['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'][$ticket->status] }}</span></td>
                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr><td colspan="4">Aucune demande.</td></tr>
        @endforelse
    </table>
</div>
@endsection