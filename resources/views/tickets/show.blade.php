
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket Details</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; margin: 40px; }
        .container { max-width: 700px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        .btn { background: #087e8b; color: white; border: 0; padding: 10px 15px; border-radius: 5px; cursor: pointer; }
        select { padding: 10px; margin: 10px; }
        .success { color: green; }
    </style>
</head>
<body>
<div class="container">

    <h1>Ticket Details</h1>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    <h2>{{ $ticket->title }}</h2>

    <p><strong>Description:</strong></p>
    <p>{{ $ticket->description }}</p>

    <p><strong>Priority:</strong> {{ $ticket->priority }}</p>
    <p><strong>Current Status:</strong> {{ $ticket->status }}</p>

    <hr>

    <h3>Update Ticket Status</h3>

    <form method="POST" action="{{ route('tickets.status', $ticket) }}">
        @csrf
        @method('PATCH')

        <select name="status">
            <option value="open" @selected($ticket->status == 'open')>Open</option>
            <option value="in_progress" @selected($ticket->status == 'in_progress')>In Progress</option>
            <option value="closed" @selected($ticket->status == 'closed')>Closed</option>
        </select>

        <button class="btn" type="submit">Update Status</button>
    </form>

<hr>

<h3>Ticket Activity History</h3>

@forelse($ticket->histories as $history)
    <div style="background:#f4f6f9; padding:12px; margin:10px 0; border-radius:5px;">
        <strong>{{ $history->action }}</strong>
        <p>{{ $history->details }}</p>
        <small>{{ $history->created_at }}</small>
    </div>
@empty
    <p>No activity history yet.</p>
@endforelse

    <p><a href="{{ route('tickets.index') }}">Back to tickets</a></p>

</div>
</body>
</html>
