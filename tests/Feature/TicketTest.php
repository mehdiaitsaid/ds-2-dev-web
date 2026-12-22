<?php

use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

// Les tests n'ont pas besoin des fichiers CSS/JS compilés par Vite
beforeEach(fn () => $this->withoutVite());

test('la liste des demandes s\'affiche', function () {
    Ticket::create(['title' => 'Imprimante en panne', 'description' => 'Elle ne répond plus.', 'priority' => 'high']);

    $this->get('/tickets')
        ->assertOk()
        ->assertSee('Imprimante en panne')
        ->assertSee('Haute')
        ->assertSee('Nouveau');
});

test('une demande valide est créée et le Job est placé dans la file', function () {
    Queue::fake();

    $this->post('/tickets', [
        'title' => 'Accès VPN',
        'description' => 'Je ne peux plus me connecter au VPN.',
        'priority' => 'normal',
    ])->assertRedirect();

    $ticket = Ticket::first();
    expect($ticket->title)->toBe('Accès VPN')
        ->and($ticket->status)->toBe('new')
        ->and($ticket->activities()->count())->toBe(0); // pas encore traité par le worker

    Queue::assertPushed(LogTicketCreated::class, fn ($job) => $job->ticketId === $ticket->id);
});

test('une demande invalide est refusée avec des messages', function () {
    $this->post('/tickets', ['title' => '', 'description' => 'court', 'priority' => 'urgent'])
        ->assertSessionHasErrors(['title', 'description', 'priority']);

    expect(Ticket::count())->toBe(0);
});

test('le Job crée l\'activité dans l\'historique', function () {
    $ticket = Ticket::create(['title' => 'Test', 'description' => 'Description de test.', 'priority' => 'low']);

    (new LogTicketCreated($ticket->id))->handle();

    $this->get("/tickets/{$ticket->id}")
        ->assertOk()
        ->assertSee('La demande a été créée automatiquement.');
});

test('le statut peut être modifié', function () {
    $ticket = Ticket::create(['title' => 'Test', 'description' => 'Description de test.', 'priority' => 'low']);

    $this->patch("/tickets/{$ticket->id}/status", ['status' => 'in_progress'])->assertRedirect();

    expect($ticket->fresh()->status)->toBe('in_progress');
});

test('un statut invalide est refusé', function () {
    $ticket = Ticket::create(['title' => 'Test', 'description' => 'Description de test.', 'priority' => 'low']);

    $this->patch("/tickets/{$ticket->id}/status", ['status' => 'ferme'])->assertSessionHasErrors('status');

    expect($ticket->fresh()->status)->toBe('new');
});
