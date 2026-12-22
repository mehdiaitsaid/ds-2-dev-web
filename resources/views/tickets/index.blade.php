
@extends('layouts.app')

@section('title', 'Tickets')

@section('content')

<div class="container">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1>Gestion des tickets</h1>
            <p class="text-muted">Créez et suivez vos demandes.</p>
        </div>

        <span class="badge bg-primary fs-6">
            {{ $tickets->count() }} Tickets
        </span>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">

                    <h3 class="mb-3">Créer un ticket</h3>

                    <form action="{{ route('tickets.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Titre</label>
                            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea name="description"
                                      class="form-control"
                                      rows="4" required>{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Priorité</label>
                            <select name="priority" class="form-select" required>
                                <option value="low">Low</option>
                                <option value="normal">Normal</option>
                                <option value="high">High</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            Créer le ticket
                        </button>

                    </form>

                </div>
            </div>
        </div>

        <div class="col-lg-7">

            <h3 class="mb-3">Liste des tickets</h3>

            @forelse ($tickets as $ticket)

                <div class="card shadow-sm mb-3">
                    <div class="card-body">

                        <h5>{{ $ticket->title }}</h5>

                        <p class="text-muted">
                            {{ $ticket->description }}
                        </p>

                        <p class="text-muted mb-2">
                            Créé le {{ $ticket->created_at->format('d/m/Y H:i') }}
                        </p>

                        <span class="badge bg-info text-dark">
                            {{ ucfirst($ticket->priority) }}
                        </span>

                        <span class="badge bg-secondary">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                        </span>

                        <div class="mt-3">
                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="btn btn-outline-primary btn-sm">
                                Voir les détails
                            </a>
                        </div>

                    </div>
                </div>

            @empty

                <div class="alert alert-info">
                    Aucun ticket pour le moment.
                </div>

            @endforelse

        </div>

    </div>
</div>
@endsection