<?php

use App\Http\Controllers\Api\ScheduleApiController;
use App\Http\Controllers\Api\ShiftApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/shifts', [ShiftApiController::class, 'index']);
    Route::get('/shifts/{shift}', [ShiftApiController::class, 'show']);
    Route::get('/schedules', [ScheduleApiController::class, 'index']);
});
