
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HelpDesk Express</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; margin: 40px; }
        .container { max-width: 900px; margin: auto; }
        h1 { color: #173b57; }
        .btn { background: #087e8b; color: white; padding: 10px 15px; text-decoration: none; border-radius: 5px; }
        .ticket { background: white; padding: 18px; margin-top: 15px; border-radius: 8px; }
        .success { color: green; }
    </style>
</head>
<body>
<div class="container">

    <h1>HelpDesk Express</h1>
    <p>Manage your support tickets</p>

    <a class="btn" href="{{ route('tickets.create') }}">+ Create Ticket</a>

    @if(session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @forelse($tickets as $ticket)
        <div class="ticket">
            <h3>{{ $ticket->title }}</h3>
            <p>{{ $ticket->description }}</p>
            <p>Status: {{ $ticket->status }}</p>
            <p>Priority: {{ $ticket->priority }}</p>
            <a href="{{ route('tickets.show', $ticket) }}">View details</a>
        </div>
    @empty
        <p>No tickets found. Create your first ticket!</p>
    @endforelse

</div>
</body>
</html>
