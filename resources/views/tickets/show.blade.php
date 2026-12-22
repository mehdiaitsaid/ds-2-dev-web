@extends('layouts.app')

@section('content')

@php
    $priorities = [
        'low' => 'Faible',
        'normal' => 'Normale',
        'high' => 'Haute'
    ];

    $statuses = [
        'new' => 'Nouveau',
        'in_progress' => 'En cours',
        'resolved' => 'Résolu'
    ];
@endphp

<a href="{{ route('tickets.index') }}"
   class="btn btn-outline-secondary mb-4">
    Retour aux demandes
</a>

<h2 class="fw-bold">Demande #{{ $ticket->id }}</h2>

<p class="text-secondary">
    Détails et historique de la demande.
</p>

<div class="row g-4">

    <div class="col-md-8">

        <div class="card shadow-sm p-4 mb-4">

            <h4 class="fw-bold">{{ $ticket->title }}</h4>

            <hr>

            <h6 class="fw-semibold">Description</h6>

            <p style="white-space: pre-wrap">{{ $ticket->description }}</p>

            <hr>

            <div class="row">
                <div class="col-md-4">
                    <small class="text-secondary">Priorité</small>
                    <p class="fw-semibold">
                        {{ $priorities[$ticket->priority] }}
                    </p>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Statut</small>
                    <p class="fw-semibold">
                        {{ $statuses[$ticket->status] }}
                    </p>
                </div>

                <div class="col-md-4">
                    <small class="text-secondary">Date de création</small>
                    <p class="fw-semibold">
                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>

        </div>

        <div class="card shadow-sm p-4">

            <h5 class="fw-bold mb-4">Historique des événements</h5>

            @forelse($ticket->activities as $activity)

                <div class="border-start border-primary border-3 ps-3 mb-3">

                    <p class="fw-semibold mb-1">
                        {{ $activity->message }}
                    </p>

                    <small class="text-secondary">
                        {{ $activity->created_at->format('d/m/Y H:i:s') }}
                    </small>

                </div>

            @empty

                <p class="text-secondary">
                    Aucun événement enregistré pour le moment.
                </p>

            @endforelse

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow-sm p-4">

            <h5 class="fw-bold mb-3">Modifier le statut</h5>

            <form action="{{ route('tickets.updateStatus', $ticket) }}"
                  method="POST">

                @csrf
                @method('PATCH')

                <select name="status"
                        class="form-select mb-3 @error('status') is-invalid @enderror">

                    @foreach($statuses as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('status', $ticket->status) == $value)>
                            {{ $label }}
                        </option>

                    @endforeach

                </select>

                @error('status')
                    <div class="text-danger mb-3">
                        {{ $message }}
                    </div>
                @enderror

                <button type="submit"
                        class="btn btn-primary w-100">
                    Enregistrer
                </button>

            </form>

        </div>

    </div>

</div>

@endsection