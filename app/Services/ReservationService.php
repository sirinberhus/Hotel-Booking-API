<?php
namespace App\Services;

use App\Models\Reservation;
use App\Models\Room;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /**
     * Concurrency control for the create reservations
     */
    public function createReservation(array $data): Reservation
    {
        return DB::transaction(function () use ($data){
            // locking the room
            Room::where('id',$data['room_id'])
            ->lockForUpdate()
            ->firstOrFail();

            $exists = Reservation::where('room_id', $data['room_id'])
            ->overlapping($data['start_date'], $data['end_date'])
            ->exists();
            
            if ($exists) {
                throw ValidationException::withMessages([
                    'room_id' => 'The room was booked by another user. Please try again'
                ]);
            }

            // Triggering The ReservationCreated listener
            return Reservation::create($data);
        });
    }

    /**
     * Concurrency control for the update reservations
     */
    public function updateReservation(Reservation $reservation, array $data): Reservation
    {
        
        if ($reservation->status === 'cancelled') {
            throw ValidationException::withMessages([
                'You can not update a reservation that has already been cancelled.'
            ]);
        }

        return DB::transaction(function () use ($reservation, $data) {
            $roomId = $data['room_id'] ?? $reservation->room_id;
            $start = $data['start_date'] ?? $reservation->start_date;
            $end = $data['end_date'] ?? $reservation->end_date;

            $isBookingDetailChanged = (
                $roomId != $reservation->room_id ||
                $start != $reservation->start_date ||
                $end != $reservation->end_date
            );

            if ($isBookingDetailChanged) {
                //Lock the target room
                Room::where('id', $roomId)
                ->lockForUpdate()
                ->firstOrFail();

                $exists = Reservation::where('room_id', $roomId)
                ->where('id', '!=', $reservation->id)
                ->overlapping($start, $end)
                ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'room_id' => 'The room is not available for these new dates.'
                    ]);
                }
            }

            $reservation->update($data);

            return $reservation->refresh();
        });
    }

     /**
     * Cancel a reservation.
     */
    public function cancelReservation(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation) {
            $reservation->update(['status' => 'cancelled']);
        });
    }
}
