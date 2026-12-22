@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold">Demandes de support</h2>
        <p class="text-secondary mb-0">
            Consultez et gérez les demandes de vos clients.
        </p>
    </div>

    <a href="{{ route('tickets.create') }}"
       class="btn btn-primary">
        + Nouvelle demande
    </a>
</div>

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

    $priorityColors = [
        'low' => 'success',
        'normal' => 'secondary',
        'high' => 'danger'
    ];

    $statusColors = [
        'new' => 'primary',
        'in_progress' => 'warning',
        'resolved' => 'success'
    ];
@endphp

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th class="p-3">ID</th>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date de création</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td class="p-3">#{{ $ticket->id }}</td>

                        <td class="fw-semibold">
                            {{ $ticket->title }}
                        </td>

                        <td>
                            <span class="badge bg-{{ $priorityColors[$ticket->priority] }}">
                                {{ $priorities[$ticket->priority] }}
                            </span>
                        </td>

                        <td>
                            <span class="badge bg-{{ $statusColors[$ticket->status] }}">
                                {{ $statuses[$ticket->status] }}
                            </span>
                        </td>

                        <td>
                            {{ $ticket->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}"
                               class="btn btn-outline-primary btn-sm">
                                Consulter
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6"
                            class="text-center text-secondary py-5">
                            Aucune demande disponible.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection