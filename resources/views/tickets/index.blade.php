
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            margin: 0;
            padding: 40px 20px;
            color: #263449;
        }

        .container {
            max-width: 1050px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h1 {
            color: #173b68;
            margin: 0 0 8px;
            font-size: 28px;
        }

        .subtitle {
            color: #7b8798;
            margin: 0;
        }

        .create-btn {
            background: #2864b4;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        .create-btn:hover {
            background: #174b91;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .card h2 {
            color: #173b68;
            font-size: 19px;
            margin-top: 0;
        }

        .count {
            background: #eaf2ff;
            padding: 18px;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        .count strong {
            display: block;
            font-size: 26px;
            color: #2864b4;
            margin-top: 5px;
        }

        .table-wrapper {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #edf0f5;
            white-space: nowrap;
        }

        th {
            background: #f5f7fb;
            color: #53647b;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        tr:hover td {
            background: #fafcff;
        }

        .badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: bold;
        }

        .new {
            background: #e8f1ff;
            color: #2864b4;
        }

        .in_progress {
            background: #fff2d8;
            color: #a56a00;
        }

        .resolved {
            background: #e2f7eb;
            color: #21834c;
        }

        .priority {
            text-transform: capitalize;
            color: #53647b;
            font-weight: bold;
        }

        .view-btn {
            color: #2864b4;
            text-decoration: none;
            font-weight: bold;
        }

        .view-btn:hover {
            text-decoration: underline;
        }

        .success {
            background: #e2f7eb;
            color: #21834c;
            padding: 12px;
            border-radius: 8px;
        }

        .empty {
            text-align: center;
            color: #8995a5;
            padding: 30px;
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .header {
                align-items: flex-start;
                flex-direction: column;
            }

            .card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>HelpDesk Express</h1>
            <p class="subtitle">Manage your support tickets easily.</p>
        </div>

        <a class="create-btn" href="{{ route('tickets.create') }}">
            + Create Ticket
        </a>
    </div>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <div class="count">
        Total Tickets
        <strong>{{ $tickets->count() }}</strong>
    </div>

    <div class="card">
        <h2>All Support Tickets</h2>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Priority</th>
                        <th>Status</th>
                        <th>Created At</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($tickets as $ticket)
                        <tr>
                            <td>{{ $ticket->title }}</td>

                            <td class="priority">
                                {{ ucfirst($ticket->priority) }}
                            </td>

                            <td>
                                <span class="badge {{ $ticket->status }}">
                                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                                </span>
                            </td>

                            <td>
                                {{ $ticket->created_at->format('d/m/Y') }}
                            </td>

                            <td>
                                <a class="view-btn"
                                   href="{{ route('tickets.show', $ticket) }}">
                                    View Details →
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty">
                                No tickets found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>
