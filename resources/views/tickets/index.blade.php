@extends('layouts.app')

@section('title', 'Liste des demandes — HelpDesk Express')

@section('content')
    <div class="page-header">
        <h1>Demandes de support</h1>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">+ Créer une demande</a>
    </div>

    <div class="card">
        @if ($tickets->isEmpty())
            <p class="muted">Aucune demande enregistrée pour le moment.</p>
            <a href="{{ route('tickets.create') }}" class="btn btn-primary">Créer la première demande</a>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Titre</th>
                        <th>Priorité</th>
                        <th>Statut</th>
                        <th>Date de création</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->id }}</td>
                            <td>
                                <a href="{{ route('tickets.show', $ticket) }}" class="link">{{ $ticket->title }}</a>
                            </td>
                            <td>
                                <span class="badge badge-{{ $ticket->priority }}">
                                    {{ $ticket->priorityLabel() }}
                                </span>
                            </td>
                            <td>
                                <span class="badge badge-{{ $ticket->status }}">
                                    {{ $ticket->statusLabel() }}
                                </span>
                            </td>
                            <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            <td>
                                <a href="{{ route('tickets.show', $ticket) }}" class="link">Voir détails</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection