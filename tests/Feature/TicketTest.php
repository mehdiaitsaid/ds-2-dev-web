<?php

namespace Tests\Feature;

use App\Jobs\LogTicketCreated;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_list_page_is_accessible(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_ticket_creation_page_is_accessible(): void
    {
        $this->get('/tickets/create')->assertOk();
    }

    public function test_user_can_create_a_ticket(): void
    {
        Queue::fake();

        $user = User::factory()->create();

        $response = $this->post('/tickets', [
            'title' => 'Test ticket',
            'description' => 'Testing ticket creation',
            'priority' => 'Medium',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'user_id' => $user->id,
            'title' => 'Test ticket',
            'priority' => 'Medium',
            'status' => 'Nouveau',
        ]);

        Queue::assertPushed(LogTicketCreated::class);
    }

    public function test_ticket_requires_a_title(): void
    {
        User::factory()->create();

        $response = $this->post('/tickets', [
            'title' => '',
            'description' => 'Testing validation',
            'priority' => 'Medium',
        ]);

        $response->assertSessionHasErrors('title');

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_ticket_status_can_be_updated(): void
    {
        $ticket = Ticket::factory()->create();

        $response = $this->patch(
            "/tickets/{$ticket->id}/status",
            ['status' => 'En cours']
        );

        $response->assertRedirect();

        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => 'En cours',
        ]);
    }
}