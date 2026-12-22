
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Details - HelpDesk Express</title>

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
            max-width: 750px;
            margin: auto;
        }

        h1, h2, h3 {
            color: #173b68;
        }

        .subtitle {
            color: #7b8798;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin-bottom: 20px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        .info {
            line-height: 1.9;
            color: #53647b;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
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

        .success {
            background: #e2f7eb;
            color: #21834c;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        button {
            background: #2864b4;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 7px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #174b91;
        }

        .activity {
            border-left: 3px solid #2864b4;
            padding: 10px 15px;
            margin: 15px 0;
            background: #f7f9fc;
            border-radius: 0 7px 7px 0;
        }

        .activity p {
            margin: 0 0 6px;
        }

        .date {
            color: #8995a5;
            font-size: 12px;
        }

        .back {
            display: inline-block;
            margin-top: 5px;
            color: #2864b4;
            text-decoration: none;
            font-weight: bold;
        }

        .back:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Ticket Details</h1>
    <p class="subtitle">View and manage your support request.</p>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <div class="card">
        <h2>{{ $ticket->title }}</h2>

        <div class="info">
            <p><strong>Description:</strong> {{ $ticket->description }}</p>

            <p><strong>Priority:</strong>
                {{ ucfirst($ticket->priority) }}
            </p>

            <p><strong>Status:</strong>
                <span class="badge {{ $ticket->status }}">
                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </p>

            <p><strong>Created At:</strong>
                {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>
        </div>
    </div>

    <div class="card">
        <h3>Update Status</h3>

        <form action="{{ route('tickets.update', $ticket) }}" method="POST">
            @csrf
            @method('PUT')

            <select name="status" required>
                <option value="new" {{ $ticket->status == 'new' ? 'selected' : '' }}>New</option>

                <option value="in_progress" {{ $ticket->status == 'in_progress' ? 'selected' : '' }}>In Progress</option>

                <option value="resolved" {{ $ticket->status == 'resolved' ? 'selected' : '' }}>Resolved</option>
            </select>

            <button type="submit">Update Status</button>
        </form>
    </div>

    <div class="card">
        <h3>Activity History</h3>

        @forelse($ticket->activities as $activity)
            <div class="activity">
                <p>{{ $activity->activity }}</p>
                <span class="date">
                    {{ $activity->created_at->format('d/m/Y H:i') }}
                </span>
            </div>
        @empty
            <p class="date">No activity yet.</p>
        @endforelse
    </div>

    <a class="back" href="{{ route('tickets.index') }}">
        ← Back to Tickets
    </a>

</div>

</body>
</html>
