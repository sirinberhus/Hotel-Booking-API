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
         /**
         * RoomController has already filtered out the booked rooms
         * Any room that reaches the resource is available
         */

        $displayStatus = $this->status;

        if ($request->filled('start_date', 'end_date')) {
            $displayStatus = "available";
        }

        return [
            'id' => $this->id,
            'hotel_id' => $this->hotel_id,
            'hotel' => HotelResource::make($this->whenLoaded('hotel')),
            'room_number' => $this->room_number,
            'type' => $this->type,
            'price' => (float)$this->price,
            'status' => $displayStatus,
            'created_at'=> $this->created_at,
            'updated_at'=> $this->updated_at,
        ];
    }
}
