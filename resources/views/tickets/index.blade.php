@extends('layouts.app')

@section('content')
    <h1>Liste des demandes</h1>

    <table border="1" cellpadding="6">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Créée le</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->title }}</td>
                    <td>{{ $ticket->priority }}</td>
                    <td>{{ $ticket->status }}</td>
                    <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('tickets.show', $ticket) }}">Voir</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune demande.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection
