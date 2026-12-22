@extends('layouts.app')

@section('content')
    <h1>Liste des demandes</h1>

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
            @forelse ($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ $ticket->priority }}</td>
                    <td>{{ $ticket->status }}</td>
                    <td>{{ $ticket->created_at?->format('Y-m-d H:i') }}</td>
                    <td><a href="{{ route('tickets.show', $ticket) }}">Voir</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucune demande pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
