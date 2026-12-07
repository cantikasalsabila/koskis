<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KosController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\BookController;

  //register dan login 
  Route::post('/register', [AuthController::class, 'register']);
  Route::post('/login', [AuthController::class, 'login']);
  Route::post('/logout', [AuthController::class, 'logout']);
  Route::post('/refresh', [AuthController::class, 'refresh']);
  Route::get('/me', [AuthController::class, 'me']);

// Public read routes (bisa diakses tanpa login untuk dashboard & pencarian kos)
Route::get('/kos', [KosController::class, 'index']);
Route::get('/kos/{id}', [KosController::class, 'show']);
Route::get('/images', [ImageController::class, 'getAll']);
Route::get('/images/{kos_id}', [ImageController::class, 'index']);
Route::get('/facilities', [FasilitasController::class, 'all']);
Route::get('/facilities/{id}', [FasilitasController::class, 'show']);
Route::get('/kos/{kos_id}/facilities', [FasilitasController::class, 'index']);
Route::get('/kos/{kos_id}/reviews', [ReviewController::class, 'index']);

// Protected routes (wajib login JWT)
Route::middleware(['jwt.auth'])->group(function () {
    Route::post('/kos', [KosController::class, 'store']);
    Route::put('/kos/{id}', [KosController::class, 'update']);
    Route::delete('/kos/{id}', [KosController::class, 'destroy']);

    Route::post('/images/{kos_id}', [ImageController::class, 'store'])->middleware('auth:api');
    Route::delete('/images/{id}', [ImageController::class, 'destroy'])->middleware('auth:api');

    Route::middleware(['auth:api'])->group(function () {
        Route::post('/kos/{kos_id}/facilities', [FasilitasController::class, 'store']);
        Route::put('/facilities/{id}', [FasilitasController::class, 'update']);
        Route::delete('/facilities/{id}', [FasilitasController::class, 'destroy']);

        Route::get('/bookings', [BookController::class, 'index']);
        Route::post('/bookings', [BookController::class, 'store']);
        Route::put('/bookings/{id}', [BookController::class, 'update']);
        Route::delete('/bookings/{id}', [BookController::class, 'destroy']);

        Route::post('/kos/{kos_id}/reviews', [ReviewController::class, 'store']);
        Route::put('/reviews/{id}', [ReviewController::class, 'update']);
        Route::delete('/reviews/{id}', [ReviewController::class, 'destroy']);
    });
});



