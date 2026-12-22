
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>HelpDesk Express</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f4f7fb;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e5eaf0;
        }

        .brand {
            color: #2563eb;
            font-weight: bold;
            font-size: 22px;
        }

        .main-container {
            max-width: 1100px;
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

        .table th {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
        }

        .table td {
            vertical-align: middle;
        }

        .badge {
            padding: 7px 10px;
        }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand brand" href="{{ route('tickets.index') }}">
            HelpDesk Express
        </a>

        <span class="text-secondary">Gestion des demandes</span>
    </div>
</nav>

<div class="container main-container">

    <div class="mb-4">
        <h2 class="fw-bold">Gestion des tickets</h2>
        <p class="text-secondary">Consultez et gérez les demandes de support.</p>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        <div class="col-lg-4">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Nouvelle demande</h5>

                <form method="POST" action="{{ route('tickets.store') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Titre</label>
                        <input
                            type="text"
                            name="title"
                            class="form-control"
                            placeholder="Titre du problème"
                            value="{{ old('title') }}"
                            required
                        >
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea
                            name="description"
                            class="form-control"
                            rows="4"
                            placeholder="Décrivez votre problème..."
                            required
                        >{{ old('description') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Priorité</label>
                        <select name="priority" class="form-select" required>
                            <option value="low" @selected(old('priority') === 'low')>Basse</option>
                            <option value="normal" @selected(old('priority', 'normal') === 'normal')>Normale</option>
                            <option value="high" @selected(old('priority') === 'high')>Haute</option>
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        Créer la demande
                    </button>
                </form>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="card p-4">
                <h5 class="fw-bold mb-3">Liste des demandes</h5>

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($tickets as $ticket)
                                <tr>
                                    <td>
                                        <a
                                            href="{{ route('tickets.show', $ticket) }}"
                                            class="text-decoration-none fw-semibold"
                                        >
                                            {{ $ticket->title }}
                                        </a>
                                    </td>

                                    <td>
                                        @if ($ticket->priority === 'high')
                                            <span class="badge bg-danger">Haute</span>
                                        @elseif ($ticket->priority === 'normal')
                                            <span class="badge bg-primary">Normale</span>
                                        @else
                                            <span class="badge bg-secondary">Basse</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($ticket->status === 'new')
                                            <span class="badge bg-info text-dark">Nouveau</span>
                                        @elseif ($ticket->status === 'in_progress')
                                            <span class="badge bg-warning text-dark">En cours</span>
                                        @else
                                            <span class="badge bg-success">Résolu</span>
                                        @endif
                                    </td>

                                    <td class="text-secondary small">
                                        {{ $ticket->created_at->format('d/m/Y') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-secondary py-4">
                                        Aucune demande pour le moment.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
