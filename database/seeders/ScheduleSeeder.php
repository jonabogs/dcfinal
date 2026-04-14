<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Schedule;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class ScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();
        $shifts    = Shift::all();
        $today     = now();

        // Create schedules for the next 7 days
        for ($day = 0; $day < 7; $day++) {
            $date = $today->copy()->addDays($day)->toDateString();

            foreach ($employees->take(5) as $index => $employee) {
                $shift = $shifts[$index % $shifts->count()];

                // Skip if already assigned (unique constraint)
                Schedule::firstOrCreate([
                    'employee_id' => $employee->id,
                    'shift_id'    => $shift->id,
                    'date'        => $date,
                ], ['notes' => 'Scheduled automatically']);
            }
        }
    }
}
