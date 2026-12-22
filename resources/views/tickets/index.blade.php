
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk Express - Tickets</title>
</head>
<body>

    <h1>HelpDesk Express</h1>
    <h2>All Tickets</h2>

    @forelse ($tickets as $ticket)
        <div>
            <h3>{{ $ticket->title }}</h3>

            <p>{{ $ticket->description }}</p>

            <p>Priority: {{ $ticket->priority }}</p>

            <p>Status: {{ $ticket->status }}</p>

            <hr>
        </div>
    @empty
        <p>No tickets found.</p>
    @endforelse

</body>
</html>
<a href="{{ route('tickets.create') }}">+ Create Ticket</a>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<a href="{{ route('tickets.show', $ticket->id) }}">
    View Details
</a>

<a href="{{ route('tickets.edit', $ticket->id) }}">
    Edit Ticket
</a>

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif