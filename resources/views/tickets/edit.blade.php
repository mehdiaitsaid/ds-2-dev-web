<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier le Ticket</title>
</head>
<body>

    <h1>Modifier le statut du Ticket</h1>

    <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Statut :</label>

        <select name="status">
            <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>
                Nouveau
            </option>

            <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>
                En cours
            </option>

            <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>
                Résolu
            </option>
        </select>

        <br><br>

        <button type="submit">Enregistrer</button>
    </form>

    <br>

    <a href="{{ route('tickets.show', $ticket->id) }}">Retour</a>

</body>
</html>