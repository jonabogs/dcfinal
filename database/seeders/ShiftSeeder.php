<?php

namespace Database\Seeders;

use App\Models\Shift;
use Illuminate\Database\Seeder;

class ShiftSeeder extends Seeder
{
    public function run(): void
    {
        $shifts = [
            ['name' => 'Morning Shift',   'start_time' => '06:00', 'end_time' => '14:00', 'description' => 'Early morning operations shift'],
            ['name' => 'Afternoon Shift', 'start_time' => '14:00', 'end_time' => '22:00', 'description' => 'Midday to evening shift'],
            ['name' => 'Night Shift',     'start_time' => '22:00', 'end_time' => '06:00', 'description' => 'Overnight shift'],
            ['name' => 'Day Shift',       'start_time' => '08:00', 'end_time' => '17:00', 'description' => 'Standard office hours'],
            ['name' => 'Graveyard Shift', 'start_time' => '00:00', 'end_time' => '08:00', 'description' => 'Late-night to early morning'],
        ];

        foreach ($shifts as $shift) {
            Shift::create($shift);
        }
    }
}
