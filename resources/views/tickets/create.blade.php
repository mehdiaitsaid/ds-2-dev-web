<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Ajouter un Ticket</title>
</head>
<body>

    <h1>Créer un nouveau Ticket</h1>

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <label>Titre :</label>
        <input type="text" name="title" required>
        <br><br>

        <label>Description :</label>
        <textarea name="description" required></textarea>
        <br><br>

        <label>Priorité :</label>
        <select name="priority" required>
            <option value="low">Faible</option>
            <option value="normal">Normale</option>
            <option value="high">Élevée</option>
        </select>
        <br><br>

        <button type="submit">Ajouter</button>
    </form>

    <br>
    <a href="{{ route('tickets.index') }}">Retour à la liste</a>

</body>
</html>