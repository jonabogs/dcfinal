<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreScheduleRequest;
use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Shift;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class ScheduleController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Schedules/Index', [
            'schedules' => Schedule::with(['employee', 'shift'])
                ->orderByDesc('date')
                ->get()
                ->map(fn($s) => [
                    'id'            => $s->id,
                    'employee_name' => $s->employee->full_name,
                    'shift_name'    => $s->shift->name,
                    'start_time'    => $s->shift->start_time,
                    'end_time'      => $s->shift->end_time,
                    'date'          => $s->date->format('Y-m-d'),
                    'notes'         => $s->notes,
                ]),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Schedules/Create', [
            'employees' => Employee::where('status', 'active')
                ->get(['id', 'first_name', 'last_name']),
            'shifts' => Shift::all(['id', 'name', 'start_time', 'end_time']),
        ]);
    }

    public function store(StoreScheduleRequest $request): RedirectResponse
    {
        $this->checkOverlap(
            $request->employee_id,
            $request->date,
            $request->shift_id
        );

        Schedule::create($request->validated());

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule assigned successfully.');
    }

    public function edit(Schedule $schedule): Response
    {
        return Inertia::render('Schedules/Edit', [
            'schedule'  => $schedule->load(['employee', 'shift']),
            'employees' => Employee::where('status', 'active')
                ->get(['id', 'first_name', 'last_name']),
            'shifts'    => Shift::all(['id', 'name', 'start_time', 'end_time']),
        ]);
    }

    public function update(StoreScheduleRequest $request, Schedule $schedule): RedirectResponse
    {
        $this->checkOverlap(
            $request->employee_id,
            $request->date,
            $request->shift_id,
            $schedule->id
        );

        $schedule->update($request->validated());

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule updated successfully.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('schedules.index')
            ->with('success', 'Schedule deleted successfully.');
    }

    /**
     * Prevent overlapping shift assignments for the same employee on the same date.
     * Two shifts overlap when their time ranges intersect.
     */
    private function checkOverlap(
        int $employeeId,
        string $date,
        int $shiftId,
        ?int $excludeId = null
    ): void {
        $newShift = Shift::findOrFail($shiftId);

        $existing = Schedule::with('shift')
            ->where('employee_id', $employeeId)
            ->where('date', $date)
            ->when($excludeId, fn($q) => $q->where('id', '!=', $excludeId))
            ->get();

        foreach ($existing as $schedule) {
            $existingShift = $schedule->shift;

            $overlaps = $newShift->start_time < $existingShift->end_time
                && $newShift->end_time > $existingShift->start_time;

            if ($overlaps) {
                throw ValidationException::withMessages([
                    'shift_id' => "This employee already has an overlapping shift ({$existingShift->name}) on {$date}.",
                ]);
            }
        }
    }
}
