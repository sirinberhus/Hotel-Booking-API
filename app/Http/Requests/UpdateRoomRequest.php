<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Room;

class UpdateRoomRequest extends FormRequest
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
        $roomId = $this->route('room');
        $room = Room::findOrFail($roomId);

        return [
            'hotel_id' => 'sometimes|exists:hotels,id',
            'room_number' => [
                'sometimes',
                'string',
                Rule::unique('rooms')->ignore($roomId)->where(function ($query) use ($room) {
                $hotelId = $this->hotel_id ?? $room->hotel_id;
                return $query->where('hotel_id', $hotelId);
                })
            ],
            'type' => 'sometimes|string|max:50',
            'price' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:available,booked',
        ];
    }
}
