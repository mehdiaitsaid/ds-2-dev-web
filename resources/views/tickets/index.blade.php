@extends('layout')

@section('content')
    <h2>Liste des demandes</h2>

    <table>
        <tr>
            <th>Titre</th>
            <th>Priorité</th>
            <th>Statut</th>
            <th>Créée le</th>
        </tr>
        @forelse ($tickets as $ticket)
            <tr>
                <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
                <td>{{ ['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute'][$ticket->priority] }}</td>
                <td>{{ ['new' => 'Nouveau', 'in_progress' => 'En cours', 'resolved' => 'Résolu'][$ticket->status] }}</td>
                <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">Aucune demande.</td>
            </tr>
        @endforelse
    </table>
@endsection
