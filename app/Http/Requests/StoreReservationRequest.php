<?php

namespace App\Http\Requests;

use App\Models\Reservation;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservationRequest extends FormRequest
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
            'room_id' => 'required|exists:rooms,id',
            'guest_name' => 'required|string|max:255',
            'guest_email' => 'required|email|max:255',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:pending,confirmed,cancelled'
        ];
    }


    /**
     * Cheking for overlapping
     */
    public function withValidator($validator) 
    {
        $validator->after(function ($validator) {

            $data = $validator->safe();
            
            if (!isset($data['room_id']) || !isset($data['start_date']) || !isset($data['end_date'])) {
                return;
            }

            $exists = Reservation::where('room_id', $data['room_id'])
            ->overlapping($data['start_date'], $data['end_date'])
            ->exists();

            if ($exists) {
                $validator->errors()->add('room_id', 'This room is already booked for the selected dates');
            }
        });
    }
}
