@extends('layout')
@section('title', 'Détail de la demande')
@section('content')
<div class="card"><div class="actions" style="justify-content:space-between"><h1>{{ $ticket->title }}</h1><a class="btn secondary" href="{{ route('tickets.edit',$ticket) }}">Modifier le statut</a></div>
<p><strong>Description :</strong><br>{{ $ticket->description }}</p>
<p><strong>Priorité :</strong> {{ ucfirst($ticket->priority) }}</p>
<p><strong>Statut :</strong> {{ ['new'=>'Nouveau','in_progress'=>'En cours','resolved'=>'Résolu'][$ticket->status] }}</p>
<p class="muted">Créée le {{ $ticket->created_at->format('d/m/Y à H:i') }}</p>
</div>
<div class="card"><h1>Historique</h1>
@if($ticket->activities->count())
@foreach($ticket->activities as $activity)<div class="activity"><strong>{{ $activity->message }}</strong><br><small class="muted">{{ $activity->created_at->format('d/m/Y H:i:s') }}</small></div>@endforeach
@else <p class="muted">Aucun événement pour le moment. Si la demande vient d'être créée, lancez le worker avec <code>php artisan queue:work</code>.</p> @endif
</div>
<a class="btn light" href="{{ route('tickets.index') }}">← Retour à la liste</a>
@endsection
