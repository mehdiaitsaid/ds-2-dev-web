
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Ticket - HelpDesk Express</title>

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
            max-width: 650px;
            margin: auto;
        }

        h1 {
            color: #173b68;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #7b8798;
            margin-bottom: 25px;
        }

        .card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.04);
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
            color: #34445b;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #dce3ed;
            border-radius: 7px;
            font-size: 14px;
            outline: none;
        }

        input:focus, textarea:focus, select:focus {
            border-color: #2864b4;
        }

        textarea {
            min-height: 130px;
            resize: vertical;
        }

        .error {
            background: #fff0f0;
            color: #c0392b;
            padding: 10px;
            border-radius: 7px;
            margin-bottom: 15px;
        }

        button {
            background: #2864b4;
            color: white;
            border: none;
            padding: 13px 20px;
            border-radius: 7px;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background: #174b91;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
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

    <h1>Create New Ticket</h1>
    <p class="subtitle">Fill in the information below to submit a support request.</p>

    <div class="card">

        @if($errors->any())
            <div class="error">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('tickets.store') }}" method="POST">
            @csrf

            <label for="title">Ticket Title</label>
            <input
                type="text"
                id="title"
                name="title"
                value="{{ old('title') }}"
                placeholder="Enter ticket title"
                required
            >

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                placeholder="Describe your problem..."
                required
            >{{ old('description') }}</textarea>

            <label for="priority">Priority</label>
            <select id="priority" name="priority" required>
                <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ old('priority', 'medium') == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
            </select>

            <button type="submit">Create Ticket</button>
        </form>

    </div>

    <a class="back" href="{{ route('tickets.index') }}">← Back to Tickets</a>

</div>

</body>
</html>
