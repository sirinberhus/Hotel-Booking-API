<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Exists;

class UpdateReservationRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'room_id' => 'sometimes|exists:rooms,id',
            'guest_name' => 'sometimes|string|max:255',
            'guest_email' => 'sometimes|email|max:255',
            'start_date' => 'sometimes|date|after_or_equal:today',
            'end_date' => 'sometimes|date|after:start_date',
            'status' => 'sometimes|in:pending,confirmed,cancelled'

        ];
    }

    /**
     * Cheking for overlapping reservations
     * ignoring the current reservation
     */
    public function withValidator($validator) 
    {
        $validator->after(function ($validator) {
            $data = $validator->safe();
            $reservationId = $this->route('id');
            $currentReservation = Reservation::find($reservationId);

            if (!$currentReservation) return;
            
            $roomId = $data['room_id'] ?? $currentReservation->room_id;
            $start = $data['start_date'] ?? $currentReservation->start_date;
            $end = $data['end_date'] ?? $currentReservation->end_date;

            $hasChanged = (
                $roomId != $currentReservation->room_id ||
                $start != $currentReservation->start_date ||
                $end != $currentReservation->end_date
            );

            if ($hasChanged) {
                $exists = Reservation::where('room_id', $roomId)
                    ->where('id', '!=', $reservationId) // ignore current reservation
                    ->overlapping($data['start_date'], $data['end_date'])
                    ->exists();

                if ($exists) {
                    $validator->errors()->add('room_id', 'This room is already booked for the selected dates.');
                }
            }
        });
    }
}
