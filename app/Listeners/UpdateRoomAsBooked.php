<?php

namespace App\Listeners;

use App\Events\ReservationCreated;

class UpdateRoomAsBooked
{
    public function handle(ReservationCreated $event): void
    {
        $reservation = $event->reservation;

        $reservation->room->update([
            'status' => 'booked'
        ]);
    }
}
