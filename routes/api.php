<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CardApiController;
use App\Http\Controllers\Api\GameGuideApiController;

Route::get('/cards', [CardApiController::class, 'index']);
Route::get('/cards/{target_name}', [CardApiController::class, 'show']);
Route::post('/cards', [CardApiController::class, 'store']);
Route::put('/cards/{id}', [CardApiController::class, 'update']);
Route::delete('/cards/{id}', [CardApiController::class, 'destroy']);

Route::get('/guides', [GameGuideApiController::class, 'index']);
Route::get('/guides/{id}', [GameGuideApiController::class, 'show']);