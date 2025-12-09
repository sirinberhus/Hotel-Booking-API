<?php

namespace Database\Factories;

use App\Models\Room;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addDays(rand(1, 10));

        return [
            'room_id' => Room::factory(),
            'guest_name' => fake()->name(),
            'guest_email' => fake()->email(),
            'start_date' => $start->format('Y-m-d'),
            'end_date' => $start->copy()->addDays(rand(2, 5))->format('Y-m-d'),
            'status' => 'pending'
        ];
    }
}
