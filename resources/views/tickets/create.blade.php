<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 32px 16px; background: #f3f4f6; color: #1f2937; }
        .container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 24px 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 20px; font-size: 1.35rem; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb; }
        label { display: block; margin-top: 16px; font-weight: 600; font-size: 0.9rem; color: #374151; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; margin-top: 6px; border: 1px solid #d1d5db; border-radius: 6px; box-sizing: border-box; font-size: 0.95rem; font-family: inherit; }
        input:focus, textarea:focus, select:focus { outline: none; border-color: #2563eb; }
        .error { color: #dc2626; font-size: 0.85rem; margin-top: 5px; }
        .actions { margin-top: 22px; display: flex; align-items: center; gap: 14px; }
        .btn { padding: 10px 18px; background: #2563eb; color: #ffffff; border: none; border-radius: 6px; cursor: pointer; font-size: 0.92rem; font-weight: 500; }
        .btn:hover { background: #1d4ed8; }
        .back { color: #4b5563; text-decoration: none; font-size: 0.9rem; }
        .back:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Créer une nouvelle demande</h1>

        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <label for="title">Titre</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}">
            @error('title')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="description">Description</label>
            <textarea name="description" id="description" rows="4">{{ old('description') }}</textarea>
            @error('description')
                <div class="error">{{ $message }}</div>
            @enderror

            <label for="priority">Priorité</label>
            <select name="priority" id="priority">
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Basse (low)</option>
                <option value="normal" {{ old('priority', 'normal') == 'normal' ? 'selected' : '' }}>Normale (normal)</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>Haute (high)</option>
            </select>
            @error('priority')
                <div class="error">{{ $message }}</div>
            @enderror

            <div class="actions">
                <button type="submit" class="btn">Enregistrer</button>
                <a href="{{ route('tickets.index') }}" class="back">Annuler</a>
            </div>
        </form>
    </div>
</body>
</html>