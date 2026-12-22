<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express - Nouvelle demande</title>
</head>
<body>
    <h1>Créer une demande</h1>
    <a href="{{ route('demandes') }}">← Retour à la liste</a>

    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST" style="margin-top: 15px;">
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
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Basse</option>
                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normale</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Haute</option>
            </select>
        </div><br>
        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>