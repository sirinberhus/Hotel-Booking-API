<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotelRequest;
use App\Http\Requests\UpdateHotelRequest;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class HotelController extends Controller
{
    /**
     * GET /hotels
     */
    public function index(): JsonResponse
    {
        $perPage = (int)request('per_page', config('settings.pagination_default_per_page'));
        $hotels = Hotel::query()->latest()->paginate($perPage);

        return response()->json(
            HotelResource::collection($hotels)
                ->response()
                ->getData(true)
        );
    }

    /**
     * POST /hotels
     * create a new hotel
     */
    public function store(StoreHotelRequest $request): JsonResponse
    {
        $hotel = Hotel::query()->create($request->validated());

        return (new HotelResource($hotel))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /hotels/{id}
     * Show one hotel
     */
    public function show(int $id): JsonResponse
    {
        $hotel = Hotel::query()->with('rooms')->findOrFail($id);

        return (new HotelResource($hotel))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * PUT /hotels/{id}
     * update a hotel
     */
    public function update(UpdateHotelRequest $request, int $id): JsonResponse
    {
        $hotel = Hotel::query()->findOrFail($id);

        $hotel->update($request->validated());

        return (new HotelResource($hotel))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * Delete /hotels/{id}
     * Delete a hotel
     */
    public function destroy(int $id): Response
    {
        $hotel = Hotel::query()->findOrFail($id);
        $hotel->delete();

        return response(status: Response::HTTP_NO_CONTENT);
    }
}
