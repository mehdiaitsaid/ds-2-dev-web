<h1>Demandes</h1>
<a href="{{ route('tickets.create') }}">Nouvelle demande</a>

<table>
    <tr><th>Titre</th><th>Priorité</th><th>Statut</th><th>Date</th></tr>
    @forelse ($tickets as $ticket)
        <tr>
            <td><a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a></td>
            <td>{{ $ticket->priority }}</td>
            <td>{{ $ticket->status }}</td>
            <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
        </tr>
    @empty
        <tr><td colspan="4">Aucune demande.</td></tr>
    @endforelse
</table>