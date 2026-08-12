<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HarvestController;
use App\Http\Controllers\PlantingController;
use App\Http\Controllers\PlantProblemController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('plantings', [PlantingController::class, 'index']);
    Route::post('plantings', [PlantingController::class, 'store']);
    Route::get('plantings/{planting}', [PlantingController::class, 'show']);
    Route::post('plantings/{planting}/end', [PlantingController::class, 'end']);

    Route::get('plantings/{planting}/harvests', [HarvestController::class, 'index']);
    Route::post('plantings/{planting}/harvests', [HarvestController::class, 'store']);

    Route::post('plantings/{planting}/plant-problems', [PlantProblemController::class, 'store']);
    Route::get('plant-problems/{plantProblem}', [PlantProblemController::class, 'show']);
    Route::post('plant-problems/{plantProblem}/confirm', [PlantProblemController::class, 'confirm']);
});
