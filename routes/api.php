<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\QueueController;
use App\Http\Controllers\Api\PetController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    //endpoint publik tanpa token
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/services', [ServiceController::class, 'index']);
    Route::get('/queues/availability', [ServiceController::class, 'checkAvailability']);

    //endpoint yang membutuhkan bearer token sanctum
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/pets', [PetController::class, 'index']);
        Route::post('/pets', [PetController::class, 'store']);
        Route::get('/pets/{id}', [PetController::class, 'show']);
        Route::patch('/pets/{id}', [PetController::class, 'update']);
        Route::delete('/pets/{id}', [PetController::class, 'destroy']);
        Route::get('/queues', [QueueController::class, 'index']);
        Route::post('/queues', [QueueController::class, 'store']); 
        Route::patch('/queues/{id}/cancel', [QueueController::class, 'cancel']);
    });
});
