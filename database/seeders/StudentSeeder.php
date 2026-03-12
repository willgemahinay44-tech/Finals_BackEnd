<?php

namespace Database\Seeders;

use App\Models\Student;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        if (Student::count() > 0) {
            return;
        }

        $faker = Faker::create('en_PH');

        $courseIds = range(1, 20);
        $yearLevels = ['1st Year', '2nd Year', '3rd Year', '4th Year'];
        $genders = ['Male', 'Female'];

        for ($i = 0; $i < 500; $i++) {
            $month = rand(1, 12);
            $year = rand(2022, 2024);

            Student::create([
                'name' => $faker->name(),
                'email' => $faker->unique()->safeEmail(),
                'gender' => $faker->randomElement($genders),
                'course_id' => $faker->randomElement($courseIds),
                'enrollment_date' => $year . '-' . str_pad($month, 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                'year_level' => $faker->randomElement($yearLevels),
            ]);
        }
    }
}

