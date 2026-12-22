@extends('layouts.app')

@section('title', 'Demandes')
@section('page-class', 'page--list')

@section('content')
    <div class="page-heading">
        <h2>Demandes de support</h2>
        <a class="button" href="{{ route('tickets.create') }}">+ Nouvelle demande</a>
    </div>

    <div class="card table-card">
        <table>
            <thead>
                <tr>
                    <th scope="col">Titre</th>
                    <th scope="col">Priorité</th>
                    <th scope="col">Statut</th>
                    <th scope="col">Créée le</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($tickets as $ticket)
                    <tr>
                        <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                        <td>{{ \App\Models\Ticket::PRIORITIES[$ticket->priority] }}</td>
                        <td><span class="status status--{{ $ticket->status }}">{{ \App\Models\Ticket::STATUSES[$ticket->status] }}</span></td>
                        <td>{{ $ticket->created_at->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td class="empty-cell" colspan="4">Aucune demande pour le moment.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
