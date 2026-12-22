<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; padding: 25px; border-radius: 12px; }
        a, button { background: #2563eb; color: white; padding: 10px 15px; border: 0; border-radius: 6px; text-decoration: none; cursor: pointer; }
        table { width: 100%; margin-top: 25px; border-collapse: collapse; }
        td, th { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
    </style>
</head>
<body>
<div class="container">
    <h1>HelpDesk Express</h1>
    <p>Gestion des tickets de support</p>
    <a href="{{ route('tickets.create') }}">+ Nouveau ticket</a>

    <table>
        <tr><th>Titre</th><th>Priorité</th><th>Statut</th><th>Détails</th></tr>
        @forelse($tickets as $ticket)
            <tr>
                <td>{{ $ticket->title }}</td>
                <td>{{ $ticket->priority }}</td>
                <td>{{ $ticket->status }}</td>
                <td><a href="{{ route('tickets.show', $ticket) }}">Voir</a></td>
            </tr>
        @empty
            <tr><td colspan="4">Aucun ticket pour le moment.</td></tr>
        @endforelse
    </table>
</div>
</body>
</html>