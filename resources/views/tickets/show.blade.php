<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détail du ticket #{{ $ticket->id }}</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; max-width: 700px; }
        .box { border: 1px solid #ddd; padding: 15px; margin-top: 20px; border-radius: 4px; }
        .alert { padding: 10px; background: #d4edda; color: #155724; margin-bottom: 15px; border-radius: 4px; }
        button { padding: 6px 12px; background: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Ticket #{{ $ticket->id }} : {{ $ticket->title }}</h1>
    <a href="{{ route('tickets.index') }}">← Retour à la liste</a>

    @if(session('success'))
        <div class="alert">{{ session('success') }}</div>
    @endif

    <div class="box">
        <p><strong>Description :</strong> {{ $ticket->description }}</p>
        <p><strong>Priorité :</strong> {{ $ticket->priority }}</p>
        <p><strong>Statut actuel :</strong> {{ $ticket->status }}</p>

        <form action="{{ route('tickets.updateStatus', $ticket) }}" method="POST">
            @csrf
            @method('PATCH')
            <label for="status"><strong>Modifier le statut :</strong></label>
            <select name="status" id="status">
                <option value="new" {{ $ticket->status === 'new' ? 'selected' : '' }}>New</option>
                <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="closed" {{ $ticket->status === 'closed' ? 'selected' : '' }}>Closed</option>
            </select>
            <button type="submit">Mettre à jour</button>
        </form>
    </div>

    <div class="box">
        <h3>Historique des activités (Queue)</h3>
        @forelse($ticket->activities as $activity)
            <p>- {{ $activity->message }} <small>({{ $activity->created_at }})</small></p>
        @empty
            <p>Aucune activité enregistrée pour le moment (pense à lancer <code>php artisan queue:work</code>).</p>
        @endforelse
    </div>
</body>
</html>