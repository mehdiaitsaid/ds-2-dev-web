<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail demande</title>
</head>
<body>

    <h1>Détail de la demande</h1>

    @if(session('success'))
        <p style="color:green">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <h2>{{ $ticket->title }}</h2>

    <p>{{ $ticket->description }}</p>

    <p>Priorité : {{ $ticket->priority }}</p>

    <p>Statut : {{ $ticket->status }}</p>

    <hr>

    <h3>Modifier le statut</h3>

    <form method="POST"
          action="{{ route('tickets.status', $ticket) }}">

        @csrf
        @method('PATCH')

        <select name="status">

            <option value="new"
                {{ $ticket->status == 'new' ? 'selected' : '' }}>
                Nouveau
            </option>

            <option value="in_progress"
                {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
                En cours
            </option>

            <option value="resolved"
                {{ $ticket->status == 'resolved' ? 'selected' : '' }}>
                Résolu
            </option>

        </select>

        <button type="submit">Modifier</button>

    </form>

    <hr>

    <h3>Historique des événements</h3>

    @forelse($ticket->activities as $activity)

        <p>
            {{ $activity->message }}
            - {{ $activity->created_at->format('d/m/Y H:i') }}
        </p>

    @empty

        <p>Aucun événement pour le moment.</p>

    @endforelse

    <br>

    <a href="{{ route('tickets.index') }}">
        Retour à la liste
    </a>

</body>
</html>