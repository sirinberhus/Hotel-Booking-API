<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Http\Requests\UpdateRoomRequest;
use App\Http\Resources\RoomResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Models\Room;
use Illuminate\Http\Response;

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

        $perPage = (int)request('per_page', config('settings.pagination_default_per_page'));
        $rooms = $query->orderBy('id', 'asc')->paginate($perPage);

        return response()->json(
            RoomResource::collection($rooms)
            ->response()
            ->getData(true)
        );

    }

    /**
     * POST /rooms
     */
    public function store(StoreRoomRequest $request): JsonResponse
    {
        $room = Room::query()->create($request->validated());

        return (new RoomResource($room))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /rooms/{id}
     */
    public function show(int $id): JsonResponse
    {
        $room = Room::query()->with('hotel')->findOrFail($id);

        return (new RoomResource($room))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * PUT /rooms/{id}
     */
    public function update(UpdateRoomRequest $request, int $id): JsonResponse
    {
        $room = Room::query()->findOrFail($id);
        $room->update($request->validated());

        return (new RoomResource($room))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Delete /rooms/{id}
     */
    public function destroy(int $id): Response
    {
        $room = Room::query()->findOrFail($id);
        $room->delete();

        return response(status: Response::HTTP_NO_CONTENT);
    }
}
