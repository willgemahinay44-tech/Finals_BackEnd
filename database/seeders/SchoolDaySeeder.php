<?php

namespace Database\Seeders;

use App\Models\SchoolDay;
use Illuminate\Database\Seeder;

class SchoolDaySeeder extends Seeder
{
    public function run(): void
    {
        if (SchoolDay::count() > 0) {
            return;
        }

        $holidays = [
            'New Year\'s Day',
            'Rizal Day',
            'Independence Day',
            'National Heroes Day',
            'Bonifacio Day',
            'Christmas Day',
        ];

        $events = [
            'Foundation Day',
            'Sports Fest',
            'Acquaintance Party',
            'Science Fair',
            'Cultural Night',
        ];

        $start = strtotime('2024-01-01');
        $end = strtotime('2024-12-31');

        for ($ts = $start; $ts <= $end; $ts += 86400) {
            $date = date('Y-m-d', $ts);
            $dow = date('N', $ts);

            if ($dow >= 6) {
                continue;
            }

            $type = 'class';
            $description = 'Regular Class Day';
            $attendance = rand(380, 490);

            if (in_array(date('m-d', $ts), ['01-01', '04-09', '05-01', '06-12', '08-26', '11-30', '12-25', '12-30'])) {
                $type = 'holiday';
                $description = $holidays[array_rand($holidays)];
                $attendance = 0;
            } elseif (rand(1, 20) === 1) {
                $type = 'event';
                $description = $events[array_rand($events)];
                $attendance = rand(300, 500);
            }

            SchoolDay::create([
                'date' => $date,
                'type' => $type,
                'description' => $description,
                'attendance_count' => $attendance,
            ]);
        }
    }
}

