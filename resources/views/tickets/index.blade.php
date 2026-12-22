@extends('layouts.app', ['title' => 'Demandes — HelpDesk Express'])

@section('content')
    <div class="card">
        <h1>Liste des demandes</h1>

        @if ($tickets->isEmpty())
            <p>Aucune demande enregistrée pour le moment.</p>
        @else
            <table>
                <thead>
                    <tr>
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
                            <td>{{ $ticket->title }}</td>
                            <td><span class="badge">{{ $ticket->priority_label }}</span></td>
                            <td><span class="badge">{{ $ticket->status_label }}</span></td>
                            <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                            <td><a href="{{ route('tickets.show', $ticket) }}">Voir</a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div style="margin-top: 1rem;">
                {{ $tickets->links() }}
            </div>
        @endif
    </div>
@endsection