<?php

use App\Http\Controllers\Api\HotelController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\RoomController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

/**
 * Hotel Routes 
 */

Route::get('/hotels', [HotelController::class, 'index']);
Route::post('/hotels', [HotelController::class, 'store']);
Route::get('/hotels/{id}', [HotelController::class, 'show'])->whereNumber('id');
Route::put('/hotels/{id}', [HotelController::class, 'update'])->whereNumber('id');
Route::delete('/hotels/{id}', [HotelController::class, 'destroy'])->whereNumber('id');

/**
 * Room Routes 
 */
Route::get('/rooms', [RoomController::class, 'index']);
Route::post('/rooms', [RoomController::class, 'store']);
Route::get('/rooms/{id}', [RoomController::class, 'show'])->whereNumber('id');
Route::put('/rooms/{id}', [RoomController::class, 'update'])->whereNumber('id');
Route::delete('/rooms/{id}', [RoomController::class, 'destroy'])->whereNumber('id');

/**
 * Reservation Routes 
 */
Route::get('/reservations', [ReservationController::class, 'index']);
Route::post('/reservations', [ReservationController::class, 'store']);
Route::get('/reservations/{id}', [ReservationController::class, 'show'])->whereNumber('id');
Route::put('/reservations/{id}', [ReservationController::class, 'update'])->whereNumber('id');
Route::delete('/reservations/{id}', [ReservationController::class, 'destroy'])->whereNumber('id');