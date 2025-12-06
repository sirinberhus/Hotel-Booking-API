<?php

namespace Database\Factories;

use App\Models\Hotel;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Room>
 */
class RoomFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $types = ['Standard', 'Double', 'Suite', 'Deluxe', 'Penthouse'];

        return [
            'hotel_id' => Hotel::factory(),
            'room_number' => $this->unique()->numberBetween(100, 999),
            'type' => $this->faker->randomElement($types),
            'price' => $this->faker->randomFloat(2, 50, 800),
            'status' => $this->faker->boolean(70) ? 'available' : 'booked',
        ];
    }
}
