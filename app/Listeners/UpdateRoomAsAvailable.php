<?php

namespace App\Listeners;

use App\Events\ReservationCancelled;

class UpdateRoomAsAvailable
{
    public function handle(ReservationCancelled $event): void
    {
        $reservation = $event->reservation;

        $reservation->room->update([
            'status' => 'available'
        ]);
    }
}
