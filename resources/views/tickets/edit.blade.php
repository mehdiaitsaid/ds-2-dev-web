
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Ticket</title>
</head>
<body>

    <h1>Edit Ticket</h1>

    <form action="{{ route('tickets.update', $ticket->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Title</label>
            <input
                type="text"
                name="title"
                value="{{ old('title', $ticket->title) }}"
            >

            @error('title')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Description</label>
            <textarea name="description">{{ old('description', $ticket->description) }}</textarea>

            @error('description')
                <p style="color:red">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label>Priority</label>
            <select name="priority">
                <option value="low" @selected(old('priority', $ticket->priority) == 'low')>Low</option>
                <option value="normal" @selected(old('priority', $ticket->priority) == 'normal')>Normal</option>
                <option value="high" @selected(old('priority', $ticket->priority) == 'high')>High</option>
            </select>
        </div>

        <div>
            <label>Status</label>
            <select name="status">
                <option value="new" @selected(old('status', $ticket->status) == 'new')>New</option>
                <option value="in_progress" @selected(old('status', $ticket->status) == 'in_progress')>In Progress</option>
                <option value="resolved" @selected(old('status', $ticket->status) == 'resolved')>Resolved</option>
            </select>
        </div>

        <button type="submit">Update Ticket</button>
    </form>

    <a href="{{ route('tickets.show', $ticket->id) }}">Cancel</a>

</body>
</html>
