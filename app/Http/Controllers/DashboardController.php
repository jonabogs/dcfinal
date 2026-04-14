<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Shift;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $today = now()->toDateString();

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_employees'  => Employee::count(),
                'active_employees' => Employee::where('status', 'active')->count(),
                'total_shifts'     => Shift::count(),
                'total_schedules'  => Schedule::count(),
                'todays_schedules' => Schedule::whereDate('date', $today)->count(),
            ],
            'recentSchedules' => Schedule::with(['employee', 'shift'])
                ->orderByDesc('date')
                ->limit(5)
                ->get()
                ->map(fn($s) => [
                    'id'            => $s->id,
                    'employee_name' => $s->employee->full_name,
                    'shift_name'    => $s->shift->name,
                    'date'          => $s->date->format('M d, Y'),
                    'notes'         => $s->notes,
                ]),
        ]);
    }
}
