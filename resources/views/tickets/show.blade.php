<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détail de la demande</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 32px 16px; background: #f3f4f6; color: #1f2937; }
        .container { max-width: 720px; margin: 0 auto; background: #ffffff; padding: 24px 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        h1 { margin: 0 0 16px; font-size: 1.4rem; padding-bottom: 12px; border-bottom: 1px solid #e5e7eb; }
        h2 { margin: 24px 0 10px; font-size: 1.05rem; color: #111827; }
        .alert { padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; }
        .box { background: #f9fafb; padding: 16px; border-radius: 8px; border: 1px solid #e5e7eb; }
        .box p { margin: 8px 0; font-size: 0.95rem; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .low { background: #e5e7eb; color: #374151; }
        .normal { background: #dbeafe; color: #1e40af; }
        .high { background: #fee2e2; color: #991b1b; }
        .new { background: #fef3c7; color: #92400e; }
        .in_progress { background: #e0e7ff; color: #3730a3; }
        .resolved { background: #dcfce7; color: #166534; }
        .status-form { display: flex; gap: 10px; align-items: center; }
        select { padding: 8px 10px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 0.92rem; }
        .btn { padding: 9px 16px; background: #2563eb; color: #ffffff; border: none; border-radius: 6px; cursor: pointer; font-size: 0.9rem; font-weight: 500; }
        .btn:hover { background: #1d4ed8; }
        ul { list-style: none; padding: 0; margin: 0; }
        li { padding: 10px 12px; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; margin-bottom: 8px; font-size: 0.9rem; }
        .date { color: #6b7280; font-size: 0.82rem; margin-left: 6px; }
        .back { display: inline-block; margin-top: 18px; color: #2563eb; text-decoration: none; font-size: 0.9rem; font-weight: 500; }
        .back:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $ticket->title }}</h1>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

        <div class="box">
            <p><strong>Description :</strong> {{ $ticket->description }}</p>
            <p><strong>Priorité :</strong> <span class="badge {{ $ticket->priority }}">{{ $ticket->priority }}</span></p>
            <p><strong>Statut actuel :</strong> <span class="badge {{ $ticket->status }}">{{ $ticket->status }}</span></p>
            <p><strong>Créée le :</strong> {{ $ticket->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <h2>Modifier le statut</h2>
        <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="status-form">
            @csrf
            @method('PUT')
            <select name="status">
                <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>Nouveau</option>
                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>En cours</option>
                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Résolu</option>
            </select>
            <button type="submit" class="btn">Mettre à jour</button>
        </form>

        <h2>Historique des activités</h2>
        <ul>
            @forelse($ticket->activities as $activity)
                <li>
                    {{ $activity->message }}
                    <span class="date">({{ \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i') }})</span>
                </li>
            @empty
                <li>Aucune activité enregistrée pour le moment.</li>
            @endforelse
        </ul>

        <a href="{{ route('tickets.index') }}" class="back">← Retour à la liste</a>
    </div>
</body>
</html>