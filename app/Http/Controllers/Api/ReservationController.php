<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReservationController extends Controller
{
    protected ReservationService $reservationService;

    public function __construct(ReservationService $reservationService) 
    {
       $this->reservationService = $reservationService;
    }

    /**
     * GET /reservations
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int) request('per_page', 15);

        $reservations = Reservation::with('room.hotel')
        ->latest()
        ->paginate($perPage);

        return response()->json(
            ReservationResource::collection($reservations)
            ->response()
            ->getData(true)
        );

    }

    /**
     * POST /reservations
     */
    public function store(StoreReservationRequest $request): JsonResponse
    {
        $reservation = $this->reservationService->createReservation(
            $request->validated()
        );

        return (new ReservationResource($reservation))
        ->response()
        ->setStatusCode(201);
    }

    /**
     * GET /reservations/{id}
     */
    public function show(string $id)
    {
        $reservation = Reservation::with(['room.hotel'])->findOrFail($id);

        return (new ReservationResource($reservation))
        ->response()
        ->setStatusCode(200);
    }

    /**
     * PUT /reservations/{id}
     */
    public function update(UpdateReservationRequest $request, string $id): JsonResponse
    {
        $reservation = Reservation::findOrFail($id);

        $updateReservation = $this->reservationService->updateReservation(
            $reservation,
            $request->validated()
        );

        return (new ReservationResource($updateReservation))
        ->response()
        ->setStatusCode(200);
    }

    /**
     * DELETE /reservations/{id}
     */
    public function destroy(string $id): JsonResponse
    {
        $reservation = Reservation::findOrFail($id);

        $this->reservationService->cancelReservation($reservation);

        return response()->json([
            'message' => 'Reservation cancelled successfully',
        ], 200);
    }
}
