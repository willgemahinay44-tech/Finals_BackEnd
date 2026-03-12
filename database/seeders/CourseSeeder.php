<?php

namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            ['name' => 'Introduction to Programming', 'code' => 'IT101', 'department' => 'IT', 'units' => 3, 'capacity' => 40],
            ['name' => 'Data Structures', 'code' => 'IT201', 'department' => 'IT', 'units' => 3, 'capacity' => 35],
            ['name' => 'Web Development', 'code' => 'IT301', 'department' => 'IT', 'units' => 3, 'capacity' => 40],
            ['name' => 'Database Management', 'code' => 'IT302', 'department' => 'IT', 'units' => 3, 'capacity' => 38],
            ['name' => 'Calculus I', 'code' => 'MATH101', 'department' => 'MATH', 'units' => 4, 'capacity' => 45],
            ['name' => 'Calculus II', 'code' => 'MATH102', 'department' => 'MATH', 'units' => 4, 'capacity' => 40],
            ['name' => 'Linear Algebra', 'code' => 'MATH201', 'department' => 'MATH', 'units' => 3, 'capacity' => 35],
            ['name' => 'Physics I', 'code' => 'SCI101', 'department' => 'SCIENCE', 'units' => 4, 'capacity' => 42],
            ['name' => 'Physics II', 'code' => 'SCI102', 'department' => 'SCIENCE', 'units' => 4, 'capacity' => 40],
            ['name' => 'Chemistry', 'code' => 'SCI201', 'department' => 'SCIENCE', 'units' => 4, 'capacity' => 38],
            ['name' => 'English Communication', 'code' => 'ENG101', 'department' => 'ENGLISH', 'units' => 3, 'capacity' => 45],
            ['name' => 'Technical Writing', 'code' => 'ENG201', 'department' => 'ENGLISH', 'units' => 3, 'capacity' => 40],
            ['name' => 'Principles of Management', 'code' => 'BUS101', 'department' => 'BUSINESS', 'units' => 3, 'capacity' => 50],
            ['name' => 'Marketing Management', 'code' => 'BUS201', 'department' => 'BUSINESS', 'units' => 3, 'capacity' => 45],
            ['name' => 'Accounting I', 'code' => 'BUS102', 'department' => 'BUSINESS', 'units' => 3, 'capacity' => 42],
            ['name' => 'Filipino I', 'code' => 'FIL101', 'department' => 'FILIPINO', 'units' => 3, 'capacity' => 48],
            ['name' => 'Filipino II', 'code' => 'FIL102', 'department' => 'FILIPINO', 'units' => 3, 'capacity' => 45],
            ['name' => 'PE I', 'code' => 'PE101', 'department' => 'PE', 'units' => 2, 'capacity' => 50],
            ['name' => 'PE II', 'code' => 'PE102', 'department' => 'PE', 'units' => 2, 'capacity' => 50],
            ['name' => 'NSTP', 'code' => 'NSTP101', 'department' => 'NSTP', 'units' => 3, 'capacity' => 60],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}

