<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Batch;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        // $subjects = Subject::all();
        // $batches = Batch::all();

        // if ($subjects->count() < 2 || $batches->count() < 2) {
        //     $this->command->info('Not enough subjects or batches to seed teachers.');
        //     return;
        // }

        // Teacher::create([
        //     'name' => 'John Doe',
        //     'email' => 'john@school.com',
        //     'password' => 'password123', // will auto-hash from model
        //     'subject_id' => $subjects->first()->id,
        //     'batch_id' => $batches->first()->id,
        // ]);

        // Teacher::create([
        //     'name' => 'Jane Smith',
        //     'email' => 'jane@school.com',
        //     'password' => 'password123', // will auto-hash from model
        //     'subject_id' => $subjects->get(1)->id,
        //     'batch_id' => $batches->get(1)->id,
        // ]);
    }
}
