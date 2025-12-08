<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Room;

class RoomController extends Controller
{
    /**
     * GET /rooms
     * Fiters: hotel_id, start_date & end_date 
     */
    public function index(Request $request): JsonResponse
    {
        $query = Room::query()->with('hotel');

        // Filter by hotel
        if ($request->filled('hotel_id')) {
            $query->where('hotel_id', $request->hotel_id);
        }

        // Filter by date range
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $start = $request->start_date;
            $end = $request->end_date;

            $query->whereDoesntHave('reservations', function ($q) use ($start, $end) {
                $q->overlapping($start, $end);
            });
        }

        $perPage = (int) request('per_page', 15);
        $rooms = $query->orderBy('id', 'asc')->paginate($perPage);

      return response()->json(
            RoomResource::collection($rooms)->response()->getData(true), 200);

    }

    /**
     * POST /rooms
     */
    public function store(StoreRoomRequest $request): JsonResponse
    {
        $room = Room::create($request->validated());
        
        return (new RoomResource($room))
        ->response()
        ->setStatusCode(201);
    }

    /**
     * GET /rooms/{id}
     */
    public function show(string $id): JsonResponse
    {
        $room = Room::with('hotel')->findOrFail($id);

        return (new RoomResource($room))
        ->response()
        ->setStatusCode(200);
    }

    /**
     * PUT /rooms/{id}
     */
    public function update(UpdateRoomRequest $request, string $id): JsonResponse
    {
        $room = Room::findOrFail($id);
        $room->update($request->validated());

        return (new RoomResource($room))
        ->response()
        ->setStatusCode(200);
    }

    /**
     * Delete /rooms/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $room = Room::findOrFail($id);
        $room->delete();

        return response()->json([
            'message' => 'Room deleted successfully',
        ]);
    }
}
