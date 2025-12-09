<?php

namespace Database\Seeders;

use App\Models\Reservation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Room;
use Illuminate\Support\Carbon;
use App\Events\ReservationCreated;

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
                $reservation = Reservation::factory()->create([
                    'room_id' => $room->id,
                    'start_date' => Carbon::yesterday(),
                    'end_date' => Carbon::tomorrow(),
                    'status' => 'confirmed'
                ]);

                event(new ReservationCreated($reservation));
            }

            // Next 10 rooms are booked for next week
            elseif ($index < 20) {
                $reservation= Reservation::factory()->create([
                    'room_id' => $room->id,
                    'start_date' => Carbon::now()->addDays(7),
                    'end_date' => Carbon::now()->addDays(10),
                    'status' => 'confirmed'
                ]);

                event(new ReservationCreated($reservation));
            }

        }
    } 
}
