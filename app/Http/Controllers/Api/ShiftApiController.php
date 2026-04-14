<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\JsonResponse;

class ShiftApiController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Shift::withCount('schedules')->latest()->get());
    }

    public function show(Shift $shift): JsonResponse
    {
        return response()->json($shift->load('schedules.employee'));
    }
}
