@extends('layout')
@section('title', 'Modifier le statut')
@section('content')
<div class="card"><h1>Modifier le statut</h1><p><strong>{{ $ticket->title }}</strong></p>
<form method="POST" action="{{ route('tickets.update',$ticket) }}">@csrf @method('PUT')
<label for="status">Nouveau statut</label><select id="status" name="status" required>
<option value="new" @selected(old('status',$ticket->status)==='new')>Nouveau</option>
<option value="in_progress" @selected(old('status',$ticket->status)==='in_progress')>En cours</option>
<option value="resolved" @selected(old('status',$ticket->status)==='resolved')>Résolu</option>
</select>@error('status')<p class="error">{{ $message }}</p>@enderror
<div class="actions" style="margin-top:18px"><button class="btn">Enregistrer le statut</button><a class="btn light" href="{{ route('tickets.show',$ticket) }}">Retour</a></div>
</form></div>
@endsection
