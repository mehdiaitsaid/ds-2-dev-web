<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail de la demande</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 750px; margin: 40px auto; padding: 0 20px; background: #f8fafc; }
        .card { background: #fff; padding: 24px; border-radius: 8px; border: 1px solid #e2e8f0; margin-top: 16px; }
        .success { background: #dcfce7; color: #166534; padding: 10px; border-radius: 6px; margin-top: 12px; }
        .activity { border-left: 3px solid #2563eb; padding-left: 12px; margin-bottom: 10px; }
        button { background: #2563eb; color: #fff; padding: 8px 14px; border: none; border-radius: 6px; cursor: pointer; }
    </style>
</head>
<body>
    <a href="{{ route('tickets.index') }}">← Retour à la liste</a>

    @if(session('success'))
        <div class="success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <h2>{{ $ticket->title }}</h2>
        <p><strong>Priorité :</strong> {{ ucfirst($ticket->priority) }}</p>
        <p><strong>Créée le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
        <p>{{ $ticket->description }}</p>

        <hr>

        <form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST">
            @csrf
            @method('PATCH')
            <label><strong>Modifier le statut :</strong></label>
            <select name="status">
                <option value="new" {{ $ticket->status === 'new' ? 'selected' : '' }}>Nouveau</option>
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Résolu</option>
            </select>
            <button type="submit">Mettre à jour</button>
        </form>
    </div>

    <div class="card">
        <h3>Historique des événements</h3>
        @forelse($ticket->activities as $activity)
            <div class="activity">
                <div>{{ $activity->message }}</div>
                <small style="color: #64748b;">{{ $activity->created_at }}</small>
            </div>
        @empty
            <p style="color: #64748b;">Aucune activité enregistrée pour le moment (lancez <code>php artisan queue:work</code>).</p>
        @endforelse
    </div>
</body>
</html>