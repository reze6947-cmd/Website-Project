<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        // All subjects are now seeded through ProgramSeeder
        // This seeder is kept for backwards compatibility and normalization purposes
        
        // Normalize legacy/incorrect unit codes that may exist in the DB
        $mappings = [
            '50031105' => '500311105',
            '50031106' => '500311106',
            '50031107' => '500311107',
            '50031108' => '500311108',
            'HCS32314' => 'HCS323314',
            'HCS32315' => 'HCS323315',
            'HCS32316' => 'HCS323316',
            'HCS32317' => 'HCS323317',
            'HCS32318' => 'HCS323318',
        ];

        // Normalize legacy/incorrect unit codes in PHP to avoid MySQL numeric-casting issues
        $allSubjects = Subject::all();

        foreach ($mappings as $old => $new) {
            $updated = false;
            foreach ($allSubjects as $s) {
                // Use strict string comparison
                if ((string)$s->unit_code === (string)$old) {
                    $s->unit_code = $new;
                    $s->save();
                    $updated = true;
                }
            }

            if (! $updated) {
                $this->command->line("No rows needed normalization for {$old} -> {$new}");
            } else {
                $this->command->line("Normalized unit_code {$old} -> {$new}");
            }
        }

        $this->command->info('Subject normalization completed!');
    }
}