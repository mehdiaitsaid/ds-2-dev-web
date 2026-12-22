<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande #{{ $ticket->id }} — HelpDesk Express</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 750px; margin: 40px auto; padding: 0 20px; }
        .card { border: 1px solid #ddd; padding: 20px; border-radius: 6px; margin-bottom: 20px; }
        .success { background: #dcfce7; color: #166534; padding: 10px 15px; border-radius: 5px; margin-bottom: 15px; }
        .btn { padding: 7px 14px; background: #2563eb; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        select { padding: 6px; }
        ul { padding-left: 20px; }
    </style>
</head>
<body>
    <p><a href="{{ route('tickets.index') }}">&larr; Retour à la liste</a></p>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h1>#{{ $ticket->id }} — {{ $ticket->title }}</h1>
        <p><strong>Description :</strong><br>{{ $ticket->description }}</p>
        <p><strong>Priorité :</strong> {{ ucfirst($ticket->priority) }}</p>
        <p><strong>Créée le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>

        <form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST">
            @csrf
            @method('PATCH')
            <label for="status"><strong>Statut :</strong></label>
            <select name="status" id="status">
                <option value="new" {{ $ticket->status === 'new' ? 'selected' : '' }}>Nouveau</option>
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Résolu</option>
            </select>
            <button type="submit" class="btn">Mettre à jour</button>
        </form>
    </div>

    <div class="card">
        <h2>Historique des activités</h2>
        @forelse($ticket->activities as $activity)
            <ul>
                <li>
                    <strong>{{ $activity->created_at->format('d/m/Y H:i:s') }} :</strong>
                    {{ $activity->message }}
                </li>
            </ul>
        @empty
            <p><em>Aucune activité enregistrée pour le moment. (Lancez <code>php artisan queue:work</code> pour exécuter le Job.)</em></p>
        @endforelse
    </div>
</body>
</html>