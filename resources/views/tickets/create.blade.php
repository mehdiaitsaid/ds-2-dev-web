<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Nouvelle demande</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; background: #f8fafc; }
        .card { background: #fff; padding: 24px; border-radius: 8px; border: 1px solid #e2e8f0; }
        label { display: block; margin-top: 14px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 6px; box-sizing: border-box; }
        .error { color: #dc2626; font-size: 13px; margin-top: 4px; }
        button { margin-top: 18px; background: #2563eb; color: #fff; padding: 10px 16px; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <a href="{{ route('tickets.index') }}">← Retour à la liste</a>
    <div class="card" style="margin-top: 16px;">
        <h2>Créer une demande</h2>

        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <label>Titre</label>
            <input type="text" name="title" value="{{ old('title') }}">
            @error('title') <div class="error">{{ $message }}</div> @enderror

            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>
            @error('description') <div class="error">{{ $message }}</div> @enderror

            <label>Priorité</label>
            <select name="priority">
                <option value="low" {{ old('priority') === 'low' ? 'selected' : '' }}>Basse (low)</option>
                <option value="normal" {{ old('priority', 'normal') === 'normal' ? 'selected' : '' }}>Normale (normal)</option>
                <option value="high" {{ old('priority') === 'high' ? 'selected' : '' }}>Haute (high)</option>
            </select>
            @error('priority') <div class="error">{{ $message }}</div> @enderror

            <button type="submit">Créer la demande</button>
        </form>
    </div>
</body>
</html>