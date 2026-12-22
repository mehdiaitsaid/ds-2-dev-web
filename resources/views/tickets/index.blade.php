<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express — Liste des demandes</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { padding: 8px 14px; background: #2563eb; color: #fff; text-decoration: none; border-radius: 5px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #f3f4f6; }
        .badge { padding: 3px 8px; border-radius: 4px; font-size: 13px; background: #e5e7eb; }
    </style>
</head>
<body>
    <div class="header">
        <h1>HelpDesk Express</h1>
        <a href="{{ route('tickets.create') }}" class="btn">+ Nouvelle demande</a>
    </div>

    <table>
        <thead>
            <tr>
                <th>Titre</th>
                <th>Priorité</th>
                <th>Statut</th>
                <th>Date de création</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tickets as $ticket)
                <tr>
                    <td>{{ $ticket->title }}</td>
                    <td><span class="badge">{{ ucfirst($ticket->priority) }}</span></td>
                    <td>
                        <span class="badge">
                            @if($ticket->status === 'new') Nouveau
                            @elseif($ticket->status === 'in_progress') En cours
                            @else Résolu
                            @endif
                        </span>
                    </td>
                    <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('tickets.show', $ticket) }}">Voir détail</a></td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucune demande pour le moment.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>