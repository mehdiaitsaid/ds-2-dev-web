<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nouvelle demande</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
            color: #263445;
        }

        .container {
            max-width: 650px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #00000010;
        }

        h1 {
            margin-top: 0;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            font-weight: bold;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        textarea {
            height: 130px;
            resize: vertical;
        }

        .btn {
            margin-top: 22px;
            background: #2563eb;
            color: white;
            padding: 12px 20px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('tickets.index') }}" class="back">
            ← Retour à la liste
        </a>

        <h1>Créer une demande</h1>
        <p>Remplissez les informations ci-dessous.</p>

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

            <label for="title">Titre</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Titre de la demande"
                required
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                placeholder="Décrivez votre problème..."
                required
            >{{ old('description') }}</textarea>

            <label for="priority">Priorité</label>
            <select id="priority" name="priority" required>
                <option value="">Choisir une priorité</option>
                <option value="low" @selected(old('priority') === 'low')>Faible</option>
                <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normale</option>
                <option value="high" @selected(old('priority') === 'high')>Élevée</option>
            </select>

            <button type="submit" class="btn">
                Créer la demande
            </button>
        </form>

    </div>
</body>
</html>