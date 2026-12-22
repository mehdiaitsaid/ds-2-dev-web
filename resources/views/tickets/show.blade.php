
@extends('layouts.app')

@section('title', 'Ticket Details')

@section('content')

<div class="container">

    <a href="{{ route('tickets.index') }}" class="btn btn-secondary mb-4">
        Retour aux tickets
    </a>

    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <p class="mb-0">{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <div class="card shadow-sm mb-4">
        <div class="card-body">

            <h2>{{ $ticket->title }}</h2>

            <p class="text-muted">
                {{ $ticket->description }}
            </p>

            <p>
                <strong>Priority:</strong>
                <span class="badge bg-info text-dark">
                    {{ ucfirst($ticket->priority) }}
                </span>
            </p>

            <p>
                <strong>Status:</strong>
                <span class="badge bg-secondary">
                    {{ ucfirst(str_replace('_', ' ', $ticket->status)) }}
                </span>
            </p>

            <p>
                <strong>Created:</strong>
                {{ $ticket->created_at->format('d/m/Y H:i') }}
            </p>

            <hr>

            <h4>Update Status</h4>

            <form action="{{ route('tickets.update', $ticket) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-3">
                    <select name="status" class="form-select">

                        <option value="new"
                            @selected($ticket->status === 'new')>
                            New
                        </option>

                        <option value="in_progress"
                            @selected($ticket->status === 'in_progress')>
                            In Progress
                        </option>

                        <option value="resolved"
                            @selected($ticket->status === 'resolved')>
                            Resolved
                        </option>

                    </select>
                </div>

                <button type="submit" class="btn btn-primary">
                    Update Status
                </button>

            </form>

        </div>
    </div>

    <div class="card shadow-sm">

        <div class="card-header">
            <h4 class="mb-0">Activity History</h4>
        </div>

        <div class="card-body">

            @forelse ($ticket->activities as $activity)

                <div class="border-bottom py-2">

                    <p class="mb-1">
                        {{ $activity->message }}
                    </p>

                    <small class="text-muted">
                        {{ $activity->created_at->format('d/m/Y H:i') }}
                    </small>

                </div>

            @empty

                <p class="text-muted">
                    No activity recorded yet.
                </p>

            @endforelse

        </div>
    </div>

</div>

@endsection