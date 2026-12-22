
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Ticket - HelpDesk Express</title>
    <style>
        body { font-family: Arial; background: #f4f6f9; margin: 40px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 25px; border-radius: 10px; }
        input, textarea, select { width: 100%; padding: 10px; margin: 8px 0 15px; box-sizing: border-box; }
        button { background: #087e8b; color: white; border: 0; padding: 12px 20px; cursor: pointer; border-radius: 5px; }
        .error { color: red; }
    </style>
</head>
<body>
<div class="container">

    <h1>Create a Ticket</h1>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        <label>Title</label>
        <input type="text" name="title" value="{{ old('title') }}" required>

        <label>Description</label>
        <textarea name="description" rows="5" required>{{ old('description') }}</textarea>

        <label>Priority</label>
        <select name="priority" required>
            <option value="low">Low</option>
            <option value="medium" selected>Medium</option>
            <option value="high">High</option>
        </select>

        <button type="submit">Create Ticket</button>
    </form>

    <p><a href="{{ route('tickets.index') }}">Back to tickets</a></p>

</div>
</body>
</html>
