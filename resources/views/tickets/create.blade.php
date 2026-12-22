<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande — HelpDesk Express</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 650px; margin: 40px auto; padding: 0 20px; }
        .group { margin-bottom: 15px; }
        label { display: block; font-weight: bold; margin-bottom: 5px; }
        input, textarea, select { width: 100%; padding: 8px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        .errors { background: #fee2e2; color: #991b1b; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; }
        .btn { padding: 9px 16px; background: #2563eb; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        a { color: #374151; margin-left: 10px; }
    </style>
</head>
<body>
    <h1>Créer une demande</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div class="group">
            <label for="title">Titre</label>
            <input type="text" id="title" name="title" value="{{ old('title') }}" required>
        </div>

        <div class="group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" required>{{ old('description') }}</textarea>
        </div>

        <div class="group">
            <label for="priority">Priorité</label>
            <select id="priority" name="priority">
                <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Basse (low)</option>
                <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normale (normal)</option>
                <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>Haute (high)</option>
            </select>
        </div>

        <button type="submit" class="btn">Envoyer la demande</button>
        <a href="{{ route('tickets.index') }}">Retour à la liste</a>
    </form>
</body>
</html>