<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer une demande</title>
</head>
<body>

    <h1>Créer une demande</h1>

    @if($errors->any())
        <ul style="color:red">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <label>Titre</label><br>
        <input type="text" name="title"
               value="{{ old('title') }}" required>

        <br><br>

        <label>Description</label><br>
        <textarea name="description" required>{{ old('description') }}</textarea>

        <br><br>

        <label>Priorité</label><br>

        <select name="priority" required>
            <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
            <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normal</option>
            <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
        </select>

        <br><br>

        <button type="submit">Créer</button>
    </form>

    <br>

    <a href="{{ route('tickets.index') }}">Retour</a>

</body>
</html>