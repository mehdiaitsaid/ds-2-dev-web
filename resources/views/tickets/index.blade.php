
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express - Tickets</title>
</head>
<body>

    <h1>HelpDesk Express</h1>
    <h2>Liste des demandes de support</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a href="{{ route('tickets.create') }}">
        + Créer une nouvelle demande
    </a>

    <hr>

    @forelse($tickets as $ticket)

        <div>
            <h3>{{ $ticket->title }}</h3>

            <p>
                <strong>Description :</strong>
                {{ $ticket->description }}
            </p>

            <p>
                <strong>Priorité :</strong>
                {{ $ticket->priority }}
            </p>

            <p>
                <strong>Statut :</strong>
                {{ $ticket->status }}
            </p>

            <p>
                <strong>Date de création :</strong>
                {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>

            <a href="{{ route('tickets.show', $ticket) }}">
                Voir les détails
            </a>
        </div>

        <hr>

    @empty

        <p>Aucune demande trouvée.</p>

    @endforelse

    {{ $tickets->links() }}

</body>
</html>
