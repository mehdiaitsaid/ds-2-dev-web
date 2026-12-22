<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Liste des Tickets</title>
</head>
<body>

    <h1>Liste des Tickets</h1>

    <a href="{{ route('tickets.create') }}">Ajouter un ticket</a>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($tickets->isEmpty())
        <p>Aucun ticket pour le moment.</p>
    @else
        @foreach($tickets as $ticket)
            <div>
                <h3>{{ $ticket->title }}</h3>
                <p>{{ $ticket->description }}</p>
                <p>Priorité : {{ $ticket->priority }}</p>
                <p>Statut : {{ $ticket->status }}</p>

                <a href="{{ route('tickets.show', $ticket->id) }}">
                    Voir détails
                </a>
            </div>
            <hr>
        @endforeach
    @endif

</body>
</html>