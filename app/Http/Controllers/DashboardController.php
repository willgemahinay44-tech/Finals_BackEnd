<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\SchoolDay;
use App\Models\Student;

class DashboardController extends Controller
{
    public function stats()
    {
        $totalStudents = Student::count();
        $totalCourses = Course::count();
        $totalSchoolDays = SchoolDay::where('type', 'class')->count();
        $avgAttendance = SchoolDay::where('type', 'class')->avg('attendance_count');

        return response()->json([
            'total_students' => $totalStudents,
            'total_courses' => $totalCourses,
            'total_school_days' => $totalSchoolDays,
            'avg_attendance' => $avgAttendance !== null ? round($avgAttendance) : 0,
        ]);
    }

    public function enrollmentTrends()
    {
        $data = [];
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];

        for ($m = 1; $m <= 12; $m++) {
            $count = Student::whereMonth('enrollment_date', $m)
                ->whereYear('enrollment_date', 2024)
                ->count();

            $data[] = [
                'month' => $months[$m - 1],
                'students' => $count,
            ];
        }

        return response()->json($data);
    }

    public function courseDistribution()
    {
        $courses = Course::withCount('students')
            ->get()
            ->map(function (Course $course) {
                return [
                    'name' => $course->code,
                    'fullName' => $course->name,
                    'value' => $course->students_count,
                ];
            });

        return response()->json($courses);
    }

    public function attendancePatterns()
    {
        $data = SchoolDay::where('type', 'class')
            ->orderBy('date')
            ->get()
            ->groupBy(function (SchoolDay $day) {
                return date('M', strtotime($day->date));
            })
            ->map(function ($days, $month) {
                return [
                    'month' => $month,
                    'avgAttendance' => round($days->avg('attendance_count')),
                    'days' => $days->count(),
                ];
            })
            ->values();

        return response()->json($data);
    }
}

