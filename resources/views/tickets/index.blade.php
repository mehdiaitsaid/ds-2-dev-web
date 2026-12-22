```blade
@extends('layouts.app')

@section('title', 'Liste des demandes')

@section('content')

<div class="card">

    <h2>Liste des demandes</h2>

    <a href="{{ route('tickets.create') }}" class="btn">
        + Nouvelle demande
    </a>

    <br><br>

    @if($tickets->isEmpty())

        <p>Aucune demande disponible.</p>

    @else

        <table>
            <thead>
                <tr>
                    <th>Titre</th>
                    <th>Priorité</th>
                    <th>Statut</th>
                    <th>Date de création</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->title }}</td>

                        <td>
                            <span class="badge priority-{{ $ticket->priority }}">
                                {{ ucfirst($ticket->priority) }}
                            </span>
                        </td>

                        <td>
                            <span class="badge status-{{ $ticket->status }}">
                                @if($ticket->status == 'new')
                                    Nouveau
                                @elseif($ticket->status == 'in_progress')
                                    En cours
                                @else
                                    Résolu
                                @endif
                            </span>
                        </td>

                        <td>
                            {{ $ticket->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            <a href="{{ route('tickets.show', $ticket->id) }}"
                               class="btn">
                                Détails
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    @endif

</div>

@endsection
```