<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande</title>
</head>
<body>
    <h1>Créer une demande</h1>
    <p><a href="{{ route('tickets.index') }}">Retour</a></p>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <p>
            <label>Titre :</label><br>
            <input type="text" name="titre" value="{{ old('titre') }}">
        </p>

        <p>
            <label>Description :</label><br>
            <textarea name="description" rows="4" cols="40">{{ old('description') }}</textarea>
        </p>

        <p>
            <label>Priorité :</label><br>
            <select name="priority">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
            </select>
        </p>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>