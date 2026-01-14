<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            HrSeeder::class,
            ProgramSeeder::class, // programs with subjects must come before batches
            BatchSeeder::class,
            TeacherSeeder::class,
            StudentSeeder::class,
            GradeSeeder::class,
            PaymentTypesSeeder::class,
            CoursesTableSeeder::class,
        ]);
    }
}
