<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreReservationRequest;
use App\Http\Requests\UpdateReservationRequest;
use App\Http\Resources\ReservationResource;
use App\Models\Reservation;
use App\Services\ReservationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class ReservationController extends Controller
{
    public function __construct(protected ReservationService $reservationService)
    {
    }

    /**
     * GET /reservations
     */
    public function index(): JsonResponse
    {
        $perPage = (int)request('per_page', config('settings.pagination_default_per_page'));

        $reservations = Reservation::query()
            ->with('room.hotel')
            ->latest()
            ->paginate($perPage);

        return response()
            ->json(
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

        $reservation->refresh()->load('room.hotel');
         $reservation->room->refresh(); 

        return (new ReservationResource($reservation))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
     * GET /reservations/{id}
     */
    public function show(int $id): JsonResponse
    {
        $reservation = Reservation::query()->with(['room.hotel'])->findOrFail($id);

        return (new ReservationResource($reservation))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * PUT /reservations/{id}
     */
    public function update(UpdateReservationRequest $request, int $id): JsonResponse
    {
        $reservation = Reservation::query()->findOrFail($id);

        $updateReservation = $this->reservationService->updateReservation(
            $reservation,
            $request->validated()
        );

        return (new ReservationResource($updateReservation))
            ->response()
            ->setStatusCode(Response::HTTP_OK);
    }

    /**
     * DELETE /reservations/{id}
     */
    public function destroy(int $id): Response
    {
        $reservation = Reservation::query()->findOrFail($id);

        $this->reservationService->cancelReservation($reservation);

        return response(status: Response::HTTP_OK);
    }
}
