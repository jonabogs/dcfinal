<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreShiftRequest;
use App\Models\Shift;
use Inertia\Inertia;
use Inertia\Response;
use Illuminate\Http\RedirectResponse;

class ShiftController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Shifts/Index', [
            'shifts' => Shift::withCount('schedules')->latest()->get(),
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Shifts/Create');
    }

    public function store(StoreShiftRequest $request): RedirectResponse
    {
        Shift::create($request->validated());

        return redirect()->route('shifts.index')
            ->with('success', 'Shift created successfully.');
    }

    public function edit(Shift $shift): Response
    {
        return Inertia::render('Shifts/Edit', [
            'shift' => $shift,
        ]);
    }

    public function update(StoreShiftRequest $request, Shift $shift): RedirectResponse
    {
        $shift->update($request->validated());

        return redirect()->route('shifts.index')
            ->with('success', 'Shift updated successfully.');
    }

    public function destroy(Shift $shift): RedirectResponse
    {
        $shift->delete();

        return redirect()->route('shifts.index')
            ->with('success', 'Shift deleted successfully.');
    }
}
