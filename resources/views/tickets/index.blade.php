@extends('tickets.layout')

@section('title', 'Dashboard - HelpDesk Express')

@section('content')

<style>
    .dashboard {
        display: grid;
        grid-template-columns: 220px 1fr;
        gap: 25px;
    }

    .sidebar {
        background: #142b4a;
        border-radius: 14px;
        padding: 25px 15px;
        min-height: 500px;
        color: white;
    }

    .sidebar h2 {
        color: white;
        font-size: 19px;
        margin: 0 0 35px;
        padding: 0 10px;
    }

    .sidebar a {
        display: block;
        color: #cbd5e1;
        text-decoration: none;
        padding: 13px 12px;
        border-radius: 8px;
        margin-bottom: 8px;
        font-size: 14px;
    }

    .sidebar a.active,
    .sidebar a:hover {
        background: #2563eb;
        color: white;
    }

    .dashboard-content {
        min-width: 0;
    }

    .welcome {
        margin-bottom: 25px;
    }

    .welcome h1 {
        font-size: 27px;
        margin-bottom: 8px;
    }

    .stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
        margin-bottom: 25px;
    }

    .stat-card {
        background: white;
        padding: 22px;
        border-radius: 12px;
        border: 1px solid #e5eaf1;
        box-shadow: 0 3px 12px rgba(20, 43, 74, 0.04);
    }

    .stat-card p {
        color: #64748b;
        font-size: 13px;
        margin: 0 0 12px;
    }

    .stat-card h2 {
        font-size: 29px;
        margin: 0;
        color: #142b4a;
    }

    .table-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        gap: 10px;
    }

    .table-title h2 {
        margin: 0;
        font-size: 19px;
    }

    .ticket-table {
        overflow-x: auto;
    }

    .ticket-table table {
        min-width: 750px;
    }

    .ticket-table td a {
        text-decoration: none;
        font-weight: bold;
    }

    .status-new {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .status-progress {
        background: #fef3c7;
        color: #92400e;
    }

    .status-resolved {
        background: #dcfce7;
        color: #166534;
    }

    .empty {
        text-align: center;
        padding: 45px 15px;
        color: #64748b;
    }

    @media(max-width: 800px) {
        .dashboard {
            grid-template-columns: 1fr;
        }

        .sidebar {
            min-height: auto;
        }

        .stats {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard">

    <aside class="sidebar">

        <h2>HelpDesk Express</h2>

        <a href="{{ route('tickets.index') }}" class="active">
            ▣ &nbsp; Dashboard
        </a>

        <a href="{{ route('tickets.index') }}">
            ☷ &nbsp; Tous les tickets
        </a>

        <a href="{{ route('tickets.create') }}">
            + &nbsp; Nouveau ticket
        </a>

    </aside>

    <section class="dashboard-content">

        <div class="welcome">
            <h1>Dashboard</h1>
            <p class="muted">Bienvenue dans votre espace de gestion des demandes.</p>
        </div>

        <div class="stats">

            <div class="stat-card">
                <p>Total des tickets</p>
                <h2>{{ $tickets->count() }}</h2>
            </div>

            <div class="stat-card">
                <p>Nouveaux tickets</p>
                <h2>{{ $tickets->where('status', 'new')->count() }}</h2>
            </div>

            <div class="stat-card">
                <p>Tickets résolus</p>
                <h2>{{ $tickets->where('status', 'resolved')->count() }}</h2>
            </div>

        </div>

        <div class="card">

            <div class="table-title">
                <h2>Tickets récents</h2>

                <a class="btn" href="{{ route('tickets.create') }}">
                    + Nouveau ticket
                </a>
            </div>

            @if($tickets->isEmpty())

                <div class="empty">
                    <h3>Aucun ticket disponible</h3>
                    <p>Commencez par créer votre première demande.</p>
                    <a class="btn" href="{{ route('tickets.create') }}">
                        Créer un ticket
                    </a>
                </div>

            @else

                <div class="ticket-table">

                    <table>
                        <thead>
                            <tr>
                                <th>Titre</th>
                                <th>Priorité</th>
                                <th>Statut</th>
                                <th>Date de création</th>
                                <th>Date de modification</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($tickets as $ticket)

                                <tr>
                                    <td>
                                        <strong>{{ $ticket->title }}</strong>
                                    </td>

                                    <td>
                                        <span class="badge {{ $ticket->priority }}">
                                            {{ ucfirst($ticket->priority) }}
                                        </span>
                                    </td>

                                    <td>
                                        @if($ticket->status === 'new')
                                            <span class="badge status-new">New</span>
                                        @elseif($ticket->status === 'in_progress')
                                            <span class="badge status-progress">In progress</span>
                                        @else
                                            <span class="badge status-resolved">Resolved</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $ticket->created_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td>
                                        {{ $ticket->updated_at->format('d/m/Y H:i') }}
                                    </td>

                                    <td>
                                        <a href="{{ route('tickets.show', $ticket) }}">
                                            Voir détails →
                                        </a>
                                    </td>
                                </tr>

                            @endforeach

                        </tbody>
                    </table>

                </div>

            @endif

        </div>

    </section>

</div>

@endsection