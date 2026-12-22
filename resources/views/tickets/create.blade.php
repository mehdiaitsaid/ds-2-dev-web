@extends('layout')
@section('title', 'Nouvelle demande')
@section('content')
<div class="card"><h1>Créer une demande</h1><form method="POST" action="{{ route('tickets.store') }}">@csrf @include('tickets._form')<div class="actions" style="margin-top:18px"><button class="btn" type="submit">Enregistrer</button><a class="btn light" href="{{ route('tickets.index') }}">Annuler</a></div></form></div>
@endsection
