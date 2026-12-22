
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Détails du ticket - HelpDesk Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: white;
            border-bottom: 1px solid #e5eaf0;
        }

        .brand {
            color: #2563eb;
            font-size: 22px;
            font-weight: bold;
            text-decoration: none;
        }

        .main-container {
            max-width: 950px;
            margin: 40px auto;
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .btn-primary {
            background: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

<nav class="navbar py-3">
    <div class="container">
        <a class="brand" href="{{ route('tickets.index') }}">
            HelpDesk Express
        </a>

        <a href="{{ route('tickets.index') }}" class="btn btn-outline-primary btn-sm">
            ← Retour aux demandes
        </a>
    </div>
</nav>

<div class="container main-container">

    <div class="mb-4">
        <h2 class="fw-bold">Détails du ticket</h2>
        <p class="text-secondary">Consultez les informations de votre demande.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @error('status')
        <div class="alert alert-danger">{{ $message }}</div>
    @enderror

    <div class="card p-4 mb-4">

        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <h4 class="fw-bold">{{ $ticket->title }}</h4>
                <p class="text-secondary small">
                    Ticket #{{ $ticket->id }}
                </p>
            </div>

            @if ($ticket->status === 'new')
                <span class="badge bg-info text-dark">Nouveau</span>
            @elseif ($ticket->status === 'in_progress')
                <span class="badge bg-warning text-dark">En cours</span>
            @else
                <span class="badge bg-success">Résolu</span>
            @endif
        </div>

        <hr>

        <h6 class="fw-bold">Description</h6>
        <p class="text-secondary">{{ $ticket->description }}</p>

        <div class="row mt-3">
            <div class="col-md-6 mb-3">
                <strong>Priorité :</strong>

                @if ($ticket->priority === 'high')
                    <span class="badge bg-danger">Haute</span>
                @elseif ($ticket->priority === 'normal')
                    <span class="badge bg-primary">Normale</span>
                @else
                    <span class="badge bg-secondary">Basse</span>
                @endif
            </div>

            <div class="col-md-6 mb-3">
                <strong>Date de création :</strong>
                <span class="text-secondary">
                    {{ $ticket->created_at->format('d/m/Y H:i') }}
                </span>
            </div>
        </div>

        <hr>

        <h5 class="fw-bold mb-3">Modifier le statut</h5>

        <form method="POST" action="{{ route('tickets.status', $ticket) }}">
            @csrf
            @method('PATCH')

            <div class="row g-2">
                <div class="col-md-8">
                    <select name="status" class="form-select">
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
                </div>

                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        Modifier le statut
                    </button>
                </div>
            </div>
        </form>

    </div>

    <div class="card p-4">
        <h5 class="fw-bold mb-3">Historique des activités</h5>

        @forelse ($ticket->activities as $activity)
            <div class="border-start border-3 border-primary ps-3 mb-3">
                <p class="mb-1">{{ $activity->message }}</p>
                <small class="text-secondary">
                    {{ $activity->created_at->format('d/m/Y H:i') }}
                </small>
            </div>
        @empty
            <p class="text-secondary mb-0">
                Aucune activité enregistrée pour le moment.
            </p>
        @endforelse
    </div>

</div>

</body>
</html>
