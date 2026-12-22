<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Demande #{{ $ticket->id }} - HelpDesk Express</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 800px;">
    <a href="{{ route('tickets.index') }}" class="btn btn-link px-0 mb-3">&larr; Retour à la liste</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h1 class="h5 mb-0">Demande #{{ $ticket->id }} : {{ $ticket->title }}</h1>
            <span class="badge bg-secondary text-uppercase">{{ $ticket->priority }}</span>
        </div>
        <div class="card-body">
            <p class="mb-4">{{ $ticket->description }}</p>

            <form action="{{ route('tickets.status', $ticket) }}" method="POST" class="d-flex align-items-center gap-2">
                @csrf
                @method('PATCH')
                <label for="status" class="form-label mb-0 fw-bold">Statut :</label>
                <select name="status" id="status" class="form-select w-auto">
                    <option value="new" {{ $ticket->status === 'new' ? 'selected' : '' }}>Nouveau</option>
                    <option value="in_progress" {{ $ticket->status === 'in_progress' ? 'selected' : '' }}>En cours</option>
                    <option value="resolved" {{ $ticket->status === 'resolved' ? 'selected' : '' }}>Résolu</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Mettre à jour</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h2 class="h6 mb-0">Historique des activités (traité par la file d'attente)</h2>
        </div>
        <ul class="list-group list-group-flush">
            @forelse($ticket->activities as $activity)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $activity->message }}</span>
                    <small class="text-muted">{{ $activity->created_at }}</small>
                </li>
            @empty
                <li class="list-group-item text-muted">
                    Aucune activité pour le moment. Pense à lancer <code>php artisan queue:work</code> !
                </li>
            @endforelse
        </ul>
    </div>
</div>
</body>
</html>
