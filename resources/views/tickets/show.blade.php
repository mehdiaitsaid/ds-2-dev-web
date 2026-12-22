<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la demande</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 40px;
            color: #263445;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px #00000010;
        }

        .back {
            color: #2563eb;
            text-decoration: none;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-weight: bold;
        }

        select {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
        }

        button {
            padding: 10px 18px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .activity {
            padding: 15px;
            border-left: 3px solid #2563eb;
            background: #f8fafc;
            margin-top: 12px;
        }

        .date {
            color: #777;
            font-size: 13px;
        }
    </style>
</head>

<body>
    <div class="container">

        <a href="{{ route('tickets.index') }}" class="back">
            ← Retour à la liste
        </a>

        @if(session('success'))
            <p style="color: green;">{{ session('success') }}</p>
        @endif

        <div class="card">
            <h1>{{ $ticket->title }}</h1>

            <p><strong>Description :</strong></p>
            <p>{{ $ticket->description }}</p>

            <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>

            <p><strong>Statut actuel :</strong> {{ $ticket->status }}</p>

            <p>
                <strong>Date de création :</strong>
                {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>
        </div>

        <div class="card">
            <h2>Modifier le statut</h2>

            <form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST">
                @csrf
                @method('PATCH')

                <label for="status">Nouveau statut</label>

                <select name="status" id="status">
                    <option value="new" @selected($ticket->status === 'new')>
                        Nouveau
                    </option>

                    <option value="in_progress" @selected($ticket->status === 'in_progress')>
                        En cours
                    </option>

                    <option value="resolved" @selected($ticket->status === 'resolved')>
                        Résolu
                    </option>
                </select>

                <button type="submit">Enregistrer</button>
            </form>

            @error('status')
                <p style="color: red;">{{ $message }}</p>
            @enderror
        </div>

        <div class="card">
            <h2>Historique de la demande</h2>

            @forelse($ticket->activities->sortByDesc('created_at') as $activity)
                <div class="activity">
                    <p>{{ $activity->message }}</p>

                    <span class="date">
                        {{ $activity->created_at->format('d/m/Y H:i') }}
                    </span>
                </div>
            @empty
                <p>Aucune activité enregistrée pour le moment.</p>
            @endforelse
        </div>

    </div>
</body>
</html>