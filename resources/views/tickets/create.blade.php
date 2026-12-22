<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Nouveau ticket</title>
</head>
<body style="font-family:Arial;background:#f4f6f9;padding:30px">
<h1>Créer un ticket</h1>

<form method="POST" action="{{ route('tickets.store') }}">
    @csrf

    <p>Titre</p>
    <input type="text" name="title" required>

    <p>Description</p>
    <textarea name="description" required></textarea>

    <p>Priorité</p>
    <select name="priority">
        <option value="low">Low</option>
        <option value="normal">Normal</option>
        <option value="high">High</option>
    </select>

    <br><br>
    <button type="submit">Enregistrer</button>
</form>

<br>
<a href="{{ route('tickets.index') }}">Retour</a>
</body>
</html>