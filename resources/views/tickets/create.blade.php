<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Créer un ticket</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; max-width: 600px; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 5px; }
        button { margin-top: 20px; padding: 10px 15px; background: #28a745; color: white; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: red; font-size: 0.9em; }
    </style>
</head>
<body>
    <h1>Nouveau ticket</h1>
    <a href="{{ route('tickets.index') }}">← Retour à la liste</a>

    @if($errors->any())
        <div class="error">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf

        <label for="title">Titre :</label>
        <input type="text" name="title" id="title" value="{{ old('title') }}" required>

        <label for="description">Description :</label>
        <textarea name="description" id="description" rows="4" required>{{ old('description') }}</textarea>

        <label for="priority">Priorité :</label>
        <select name="priority" id="priority">
            <option value="low">Low (Basse)</option>
            <option value="normal" selected>Normal</option>
            <option value="high">High (Haute)</option>
        </select>

        <button type="submit">Créer le ticket</button>
    </form>
</body>
</html>