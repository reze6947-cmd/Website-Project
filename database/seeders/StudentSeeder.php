<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Student;
use App\Models\Batch;
use App\Models\Program;
use Faker\Factory as Faker;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // $faker = Faker::create();
        // $batches = Batch::all();
        // $programs = Program::all(); // We'll pick programs independently
        // $classTimes = ['AM', 'PM'];

        // $studentCounter = 1000;

        // foreach ($batches as $batch) {
        //     // Create 5–15 random students per batch (more realistic)
        //     $studentsPerBatch = $faker->numberBetween(5, 15);

        //     for ($i = 0; $i < $studentsPerBatch; $i++) {
        //         $firstName = $faker->firstName;
        //         $lastName = $faker->lastName;
        //         $email = strtolower($faker->unique()->safeEmail);
        //         $studentNo = 'STU-' . str_pad($studentCounter, 5, '0', STR_PAD_LEFT);

        //         // Randomly assign a program (or none) — simulates mixed programs in one batch
        //         $program = $programs->random();

        //         Student::create([
        //             'name'        => "$firstName $lastName",
        //             'email'       => $email,
        //             'student_no'  => $studentNo,
        //             'batch_id'    => $batch->id,
        //             'program_id'  => $program ? $program->id : null, // Can be any program or null
        //             'class_time'  => $faker->randomElement($classTimes),
        //             'archived'    => $faker->boolean(10), // 10% chance archived
        //         ]);

        //         $studentCounter++;
        //     }
        // }
    }
}