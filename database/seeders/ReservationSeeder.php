<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;
use Illuminate\Support\Carbon;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $rooms = Room::all();

        foreach($rooms as $index => $room) {

            // First 10 rooms are Occupied Now
            if ($index < 10) {
                Reservation::factory()->create([
                    'room_id' => $room->id,
                    'start_date' => Carbon::yesterday(),
                    'end_date' => Carbon::tomorrow(),
                    'status' => 'confirmed'
                ]);
            }

            // Next 10 rooms are booked for next week
            elseif ($index < 20) {
                Reservation::factory()->create([
                    'room_id' => $room->id,
                    'start_date' => Carbon::now()->addDays(7),
                    'end_date' => Carbon::now()->addDays(10),
                    'status' => 'confirmed'
                ]);
            }

        }
    } 
}
