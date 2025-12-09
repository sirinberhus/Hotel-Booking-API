<?php

namespace App\Models;

use App\Events\ReservationCancelled;
use App\Events\ReservationCreated;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'room_id',
        'guest_name',
        'guest_email',
        'start_date',
        'end_date',
        'status',
    ];

    /**
     * Relationship: A reservation belongs to a room
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Local Scope: Detect overlapping reservations
     *
     * This logic is essential when checking room availability.
     * It finds all reservations that conflict with a given date range.
     */
    public function scopeOverlapping(Builder $query, string $start, string $end): Builder
    {
        return $query->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($start, $end) {

                // CASE 1: Reservation starts inside selected range
                $q->whereBetween('start_date', [$start, $end])

                // CASE 2: Reservation ends inside selected range
                  ->orWhereBetween('end_date', [$start, $end])

                // CASE 3: Reservation fully wraps around the selected range
                  ->orWhere(function ($sub) use ($start, $end) {
                      $sub->where('start_date', '<', $start)
                          ->where('end_date', '>', $end);
                  });
            });
    }

      /**
     * Model Events
     * Automatically dispatch events when reservation is created or cancelled
     */
    protected static function booted()
    {
        // When a reservation is created → mark room as booked
        static::created(function ($reservation) {
            event(new ReservationCreated($reservation));
        });

        // When a reservation status changes to cancelled → mark room as available
        static::updated(function ($reservation) {
            if ($reservation->wasChanged('status') && $reservation->status === 'cancelled') {
                event(new ReservationCancelled($reservation));
            }
        });
    }
}
