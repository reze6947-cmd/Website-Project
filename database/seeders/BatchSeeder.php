<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Batch;
use App\Models\Program;
use App\Models\Subject;

class BatchSeeder extends Seeder
{
    public function run(): void
    {
        // // Define some realistic batch names
        // $batchNames = [
        //     'Batch 01',
        //     'Batch 02',
        //     'Batch 03',
        //     'Batch 04',
        //     'Batch 05',
        //     'Batch 06',
        //     'Batch 07',
        //     'Batch 08',
        //     'Batch 09',
        //     'Batch 10',
        // ];

        // $programs = Program::with('subjects')->get();

        // foreach ($batchNames as $name) {
        //     $batch = Batch::create([
        //         'name' => $name,
        //         'status' => 'active',
        //         'archived' => false,
        //     ]);

        //     // Optional: Randomly assign subjects from any program to this batch
        //     // This simulates mixed subjects in a batch (since batches are now program-agnostic)
        //     if ($programs->isNotEmpty()) {
        //         // Pick a random program to get subjects from
        //         $randomProgram = $programs->random();
        //         $subjectIds = $randomProgram->subjects->pluck('id')->toArray();

        //         if (!empty($subjectIds)) {
        //             // Attach all or a subset of subjects
        //             $batch->subjects()->sync($subjectIds);
        //         }
        //     }
        // }
    }
}