<?php

namespace App\Services;

use App\Events\ReservationCancelled;
use App\Events\ReservationCreated;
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
        return DB::transaction(function () use ($data) {
            // locking the room
            Room::query()
                ->where('id', $data['room_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $exists = Reservation::query()
                ->where('room_id', $data['room_id'])
                ->where('status', '!=', 'cancelled')
                ->overlapping($data['start_date'], $data['end_date'])
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'room_id' => 'The room was booked by another user. Please try again'
                ]);
            }

            $newReservation = Reservation::create($data);

            event(new ReservationCreated($newReservation));

            return $newReservation;

            // return Reservation::create($data);
        });
    }

    /**
     * Concurrency control for the update reservations
     */
    public function updateReservation(Reservation $reservation, array $data): Reservation
    {
        return DB::transaction(function () use ($reservation, $data) {
            $roomId = $data['room_id'] ?? $reservation->room_id;
            $start = $data['start_date'] ?? $reservation->start_date;
            $end = $data['end_date'] ?? $reservation->end_date;

            // Lock the target room
            Room::query()
                ->where('id', $roomId)
                ->lockForUpdate()
                ->firstOrFail();

            // Prevent DB lost update
            $newReservationState = Reservation::query()
                ->where('id', $reservation->id)
                ->first();

            if ($newReservationState->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'You can not update a reservation that has already been cancelled.'
                ]);
            }

            $isBookingDetailChanged = (
                $roomId != $newReservationState->room_id ||
                $start != $newReservationState->start_date ||
                $end != $newReservationState->end_date
            );

            if ($isBookingDetailChanged) {
                $exists = Reservation::query()
                    ->where('room_id', $roomId)
                    ->where('id', '!=', $newReservationState->id)
                    ->overlapping($start, $end)
                    ->exists();

                if ($exists) {
                    throw ValidationException::withMessages([
                        'room_id' => 'The room is not available for these new dates.'
                    ]);
                }
            }

            $reservation->update($data);

            // event(new ReservationCancelled($reservation));

            return $reservation->refresh();
        });
    }

    /**
     * Cancel a reservation.
     */
    public function cancelReservation(Reservation $reservation): void
    {
        DB::transaction(function () use ($reservation) {
            // Lock the target room
            Room::query()
                ->where('id', $reservation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $reservation->update(['status' => 'cancelled']);
            
            event(new ReservationCancelled($reservation));
        });
    }
}
