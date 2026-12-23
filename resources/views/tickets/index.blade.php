<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: system-ui, -apple-system, sans-serif; margin: 0; padding: 32px 16px; background: #f3f4f6; color: #1f2937; }
        .container { max-width: 900px; margin: 0 auto; background: #ffffff; padding: 24px 28px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.06); }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; padding-bottom: 14px; border-bottom: 1px solid #e5e7eb; }
        h1 { margin: 0; font-size: 1.4rem; }
        .btn { display: inline-block; padding: 9px 16px; background: #2563eb; color: #ffffff; text-decoration: none; border-radius: 6px; font-size: 0.9rem; font-weight: 500; }
        .btn:hover { background: #1d4ed8; }
        .alert { padding: 10px 14px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 16px; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #e5e7eb; font-size: 0.92rem; }
        th { background: #f9fafb; font-weight: 600; color: #4b5563; }
        .badge { display: inline-block; padding: 3px 9px; border-radius: 999px; font-size: 0.78rem; font-weight: 600; }
        .low { background: #e5e7eb; color: #374151; }
        .normal { background: #dbeafe; color: #1e40af; }
        .high { background: #fee2e2; color: #991b1b; }
        .new { background: #fef3c7; color: #92400e; }
        .in_progress { background: #e0e7ff; color: #3730a3; }
        .resolved { background: #dcfce7; color: #166534; }
        .link { color: #2563eb; text-decoration: none; font-weight: 500; }
        .link:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>HelpDesk Express — Demandes</h1>
            <a href="{{ route('tickets.create') }}" class="btn">+ Nouvelle demande</a>
        </div>

        @if(session('success'))
            <div class="alert">{{ session('success') }}</div>
        @endif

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
                        <td><strong>{{ $ticket->title }}</strong></td>
                        <td><span class="badge {{ $ticket->priority }}">{{ $ticket->priority }}</span></td>
                        <td><span class="badge {{ $ticket->status }}">{{ $ticket->status }}</span></td>
                        <td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td>
                        <td>
                            <a href="{{ route('tickets.show', $ticket) }}" class="link">Voir</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5">Aucune demande trouvée.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>