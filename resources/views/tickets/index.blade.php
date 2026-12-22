<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express - Demandes</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; background: #f8fafc; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
        .btn { background: #2563eb; color: #fff; padding: 10px 16px; text-decoration: none; border-radius: 6px; }
        table { width: 100%; border-collapse: collapse; background: #fff; border-radius: 8px; overflow: hidden; }
        th, td { padding: 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; }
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
                    <td>{{ ucfirst($ticket->priority) }}</td>
                    <td>
                        @if($ticket->status === 'new') Nouveau
                        @elseif($ticket->status === 'in_progress') En cours
                        @else Résolu
                        @endif
                    </td>
                    <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                    <td><a href="{{ route('tickets.show', $ticket) }}">Voir détail</a></td>
                </tr>
            @empty
                <tr><td colspan="5">Aucune demande pour le moment.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>