
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la demande</title>
</head>
<body>

    <h1>Détails de la demande</h1>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    <h2>{{ $ticket->title }}</h2>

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

    <hr>

    <h3>Modifier le statut</h3>

    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <select name="status">
            <option value="new" @selected($ticket->status === 'new')>
                Nouveau
            </option>

            <option value="in_progress" @selected($ticket->status === 'in_progress')>
                En cours
            </option>

            <option value="resolved" @selected($ticket->status === 'resolved')>
                Résolu
            </option>
        </select>

        <button type="submit">Modifier</button>
    </form>

    <hr>

    <h3>Historique des activités</h3>

    @forelse($ticket->activities as $activity)

        <div>
            <p>{{ $activity->message }}</p>

            <small>
                {{ $activity->created_at->format('d/m/Y H:i') }}
            </small>
        </div>

    @empty

        <p>Aucune activité pour cette demande.</p>

    @endforelse

    <br>

    <a href="{{ route('tickets.index') }}">
        Retour à la liste des demandes
    </a>

</body>
</html>
