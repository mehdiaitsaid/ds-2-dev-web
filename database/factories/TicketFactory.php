<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => fake()->randomElement([
                'Nouveau',
                'En cours',
                'Résolu',
            ]),
            'priority' => fake()->randomElement([
                'Low',
                'Medium',
                'High',
            ]),
        ];
    }
}