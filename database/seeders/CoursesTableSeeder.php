<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Course;

class CoursesTableSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            'HEALTH CARE SERVICES NC II',
            'CAREGIVING NC II',
            'CAREGIVING NC II - ELDERLY',
        ];

        foreach ($courses as $c) {
            Course::firstOrCreate(['name' => $c]);
        }
    }
}
