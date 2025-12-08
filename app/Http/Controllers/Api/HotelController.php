<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHotelRequest;
use App\Http\Requests\UpdateHotelRequest;
use App\Http\Resources\HotelResource;
use App\Models\Hotel;
use Illuminate\Http\JsonResponse;

class HotelController extends Controller
{
    /**
     * GET /hotels
     */
    public function index(): JsonResponse
    {
        $perPage = (int) request('per_page', 15);
        $hotels = Hotel::latest()->paginate($perPage);

        return response()->json(
        HotelResource::collection($hotels)->response()->getData(true), 200);
    }

    /**
     * POST /hotels
     * create a new hotel
     */
    public function store(StoreHotelRequest $request): JsonResponse
    {
        $hotel = Hotel::create($request->validated());

        return (new HotelResource($hotel))
        ->response()
        ->setStatusCode(201, 'Hotel created succesfully');
    }

    /**
     * GET /hotels/{id}
     * Show one hotel
     */
    public function show(string $id): JsonResponse
    {
        $hotel = Hotel::findOrFail($id);

        return (new HotelResource($hotel))
        ->response()
        ->setStatusCode(200);
    }

    /**
     * PUT /hotels/{id}
     * update a hotel
     */
    public function update(UpdateHotelRequest $request, $id): JsonResponse
    {
        $hotel  =Hotel::findOrFail($id);
        $hotel->update($request->validated());

        return (new HotelResource($hotel))
        ->response()
        ->setStatusCode(200, 'Hotel updated successfully');
    }

    /**
     * Delete /hotels/{id}
     * Delete a hotel
     */
    public function destroy($id): JsonResponse
    {
        $hotel = Hotel::findOrFail($id);
        $hotel->delete();

        return response()->json([
            'message' => 'Hotel deleted successfully',
        ], 200);
    }
}
