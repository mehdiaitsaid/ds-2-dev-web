<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une demande</title>
</head>
<body>
    <h1>Nouvelle demande</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div>
            <label>Titre :</label><br>
            <input type="text" name="title" value="{{ old('title') }}">
        </div><br>

        <div>
            <label>Description :</label><br>
            <textarea name="description">{{ old('description') }}</textarea>
        </div><br>

        <div>
            <label>Priorité :</label><br>
            <select name="priority">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
            </select>
        </div><br>

        <button type="submit">Enregistrer</button>
        <a href="{{ route('tickets.index') }}">Annuler</a>
    </form>
</body>
</html>