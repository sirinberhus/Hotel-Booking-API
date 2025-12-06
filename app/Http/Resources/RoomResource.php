<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class RoomResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'hotel' => $this->whenLoaded('hotel', function () {
                return [
                    'id' => $this->hotel->id,
                    'name' => $this->hotel->name,
                ];
            }),
            'room_number' => $this->room_number,
            'type' => $this->type,
            'price' => (float) $this->price,
            'status' => $this->status,
        ];
    }
}
