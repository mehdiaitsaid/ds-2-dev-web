<meta charset="utf-8">
<h1>Demandes</h1>
<a href="{{ route('tickets.create') }}">Nouvelle demande</a>
<ul>
@foreach ($tickets as $ticket)
    <li>
        <a href="{{ route('tickets.show', $ticket) }}">{{ $ticket->title }}</a>
        | {{ $ticket->priority }} | {{ $ticket->status }}
        | {{ $ticket->created_at->format('d/m/Y') }}
    </li>
@endforeach
</ul>