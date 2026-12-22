@extends('layout')
@section('title', 'Liste des demandes')
@section('content')
<div class="card">
    <div class="actions" style="justify-content:space-between;align-items:center"><div><h1>Demandes de support</h1><p class="muted">Consultez et suivez les demandes des clients.</p></div><a class="btn" href="{{ route('tickets.create') }}">Créer une demande</a></div>
    @if($tickets->count())
    <table><thead><tr><th>Titre</th><th>Priorité</th><th>Statut</th><th>Créée le</th><th>Action</th></tr></thead><tbody>
    @foreach($tickets as $ticket)
    <tr><td>{{ $ticket->title }}</td><td><span class="pill {{ $ticket->priority }}">{{ ucfirst($ticket->priority) }}</span></td><td>{{ ['new'=>'Nouveau','in_progress'=>'En cours','resolved'=>'Résolu'][$ticket->status] }}</td><td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td><td><a href="{{ route('tickets.show',$ticket) }}">Détails</a></td></tr>
    @endforeach
    </tbody></table>
    <div style="margin-top:18px">{{ $tickets->links() }}</div>
    @else <p>Aucune demande pour le moment.</p> @endif
</div>
@endsection
