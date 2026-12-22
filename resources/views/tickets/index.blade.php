@extends('layouts.app')

@section('content')
    <div style="display:flex; justify-content:space-between; align-items:center;">
        <h1>Liste des demandes</h1>
        <a href="{{ route('tickets.create') }}" class="btn">Créer une demande</a>
    </div>

    @if ($tickets->isEmpty())
        <p>Aucune demande pour le moment.</p>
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
                        <td>
                            <span class="badge">
                                {{ match ($ticket->priority) {
                                    'low' => 'Basse',
                                    'normal' => 'Normale',
                                    'high' => 'Haute',
                                    default => $ticket->priority,
                                } }}
                            </span>
                        </td>
                        <td>
                            <span class="badge">
                                {{ match ($ticket->status) {
                                    'new' => 'Nouveau',
                                    'in_progress' => 'En cours',
                                    'resolved' => 'Résolu',
                                    default => $ticket->status,
                                } }}
                            </span>
                        </td>
                        <td>{{ $ticket->created_at?->format('d/m/Y H:i') }}</td>
                        <td><a href="{{ route('tickets.show', $ticket) }}">Voir détail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection