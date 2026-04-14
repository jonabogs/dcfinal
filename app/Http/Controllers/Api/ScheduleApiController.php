<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ScheduleApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $schedules = Schedule::with(['employee', 'shift'])
            ->when($request->date, fn($q) => $q->whereDate('date', $request->date))
            ->when($request->employee_id, fn($q) => $q->where('employee_id', $request->employee_id))
            ->orderByDesc('date')
            ->get();

        return response()->json($schedules);
    }
}
