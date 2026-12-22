<h1>Liste des demandes</h1>

<a href="{{ route('tickets.create') }}">Nouvelle demande</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

<table border="1" cellpadding="10">
    <tr>
        <th>Titre</th>
        <th>Priorité</th>
        <th>Statut</th>
        <th>Date</th>
        <th>Action</th>
    </tr>

    @foreach($tickets as $ticket)
        <tr>
            <td>{{ $ticket->title }}</td>
            <td>{{ $ticket->priority }}</td>
            <td>{{ $ticket->status }}</td>
            <td>{{ $ticket->created_at }}</td>
            <td>
                <a href="{{ route('tickets.show', $ticket) }}">
                    Détails
                </a>
            </td>
        </tr>
    @endforeach
</table>