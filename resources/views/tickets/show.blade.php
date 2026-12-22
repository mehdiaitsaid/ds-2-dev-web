
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ticket Details</title>
</head>
<body>

    <h1>Ticket Details</h1>

    <h2>{{ $ticket->title }}</h2>

    <p><strong>Description:</strong> {{ $ticket->description }}</p>
    <p><strong>Priority:</strong> {{ $ticket->priority }}</p>
    <p><strong>Status:</strong> {{ $ticket->status }}</p>
    <p><strong>Created at:</strong> {{ $ticket->created_at }}</p>

    <hr>

    <h2>Activity History</h2>

    @forelse ($ticket->activities as $activity)
        <div>
            <p>{{ $activity->message }}</p>
            <small>{{ $activity->created_at }}</small>
        </div>
    @empty
        <p>No activities found.</p>
    @endforelse

    <hr>

    <a href="{{ route('tickets.index') }}">Back to Tickets</a>

</body>
</html>


<form
    action="{{ route('tickets.destroy', $ticket->id) }}"
    method="POST"
    onsubmit="return confirm('Are you sure you want to delete this ticket?')"
>
    @csrf
    @method('DELETE')

    <button type="submit">Delete Ticket</button>
</form>
