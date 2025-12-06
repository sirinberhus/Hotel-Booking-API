<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreRoomRequest extends FormRequest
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
            'hotel_id' => 'required|exists:hotels,id',
            'room_number' => [
                'required',
                'string',
                 Rule::unique('rooms')->where(function ($query) {
                    return $query->where('hotel_id', $this->hotel_id);
                 })
                ],
                'type' => 'required|string|max:50', 
                'price' => 'required|numeric|min:0',
                'status' => 'nullable|in:available,booked',
        ];
    }
}
