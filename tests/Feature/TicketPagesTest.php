<?php

use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the ticket list uses the support design and displays ticket status', function () {
    $ticket = Ticket::create([
        'title' => 'Impossible de me connecter',
        'description' => 'Mon mot de passe est refusé depuis ce matin.',
        'priority' => 'high',
        'status' => 'new',
    ]);

    $this->get(route('tickets.index'))
        ->assertOk()
        ->assertSee('Demandes de support')
        ->assertSee('+ Nouvelle demande')
        ->assertSee('Impossible de me connecter')
        ->assertSee('status--new', false);
});

test('the new ticket form presents inline validation feedback', function () {
    $this->followingRedirects()
        ->from(route('tickets.create'))
        ->post(route('tickets.store'), [
            'title' => '',
            'description' => '',
            'priority' => 'normal',
        ])
        ->assertOk()
        ->assertSee('Veuillez corriger les erreurs ci-dessous.')
        ->assertSee('aria-invalid="true"', false)
        ->assertSee('Annuler');
});

test('the ticket detail page shows its status controls and history', function () {
    $ticket = Ticket::create([
        'title' => 'Erreur sur la facture',
        'description' => 'Le montant affiché ne correspond pas.',
        'priority' => 'normal',
        'status' => 'in_progress',
    ]);
    $ticket->activities()->create([
        'message' => 'La demande a été créée automatiquement.',
    ]);

    $this->get(route('tickets.show', $ticket))
        ->assertOk()
        ->assertSee('Retour à la liste')
        ->assertSee('Mettre à jour')
        ->assertSee('Historique')
        ->assertSee('La demande a été créée automatiquement.');
});
