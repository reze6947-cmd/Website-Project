<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Program;
use App\Models\Subject;

class ProgramSeeder extends Seeder
{
    public function run(): void
    {
        // Create Programs
        $programs = [
            'CAREGIVING NC II',
            'CAREGIVING (ELDERLY) NC II',
            'HEALTH CARE SERVICES NC II',
        ];

        $programModels = [];
        foreach ($programs as $programName) {
            $program = Program::updateOrCreate(
                ['name' => $programName],
                ['archived' => false]
            );
            $programModels[$programName] = $program;
        }

        // Define subjects by program — now each gets its own copy
        $subjectsByProgram = [
            'CAREGIVING NC II' => [
                // BASIC COMPETENCIES
                ['name' => 'Participate in workplace communication', 'unit_code' => '500311105', 'category' => 'basic'],
                ['name' => 'Work in a team environment', 'unit_code' => '500311106', 'category' => 'basic'],
                ['name' => 'Practice career professionalism', 'unit_code' => '500311107', 'category' => 'basic'],
                ['name' => 'Practice occupational health and safety procedures', 'unit_code' => '500311108', 'category' => 'basic'],
                // COMMON
                ['name' => 'Implement and monitor infection control policies and procedures', 'unit_code' => 'HCS323201', 'category' => 'common'],
                ['name' => 'Respond effectively to difficult/challenging behavior', 'unit_code' => 'HCS323202', 'category' => 'common'],
                ['name' => 'Apply basic first aid', 'unit_code' => 'HCS323203', 'category' => 'common'],
                ['name' => 'Maintain high standard of patient services', 'unit_code' => 'HCS323204', 'category' => 'common'],
                // CORE
                ['name' => 'Provide care and support to infants/toddlers', 'unit_code' => 'HCS323301', 'category' => 'core'],
                ['name' => 'Provide care and support to children', 'unit_code' => 'HCS323302', 'category' => 'core'],
                ['name' => 'Foster social, intellectual, creative and emotional development of children', 'unit_code' => 'HCS323303', 'category' => 'core'],
                ['name' => 'Foster the physical development of children', 'unit_code' => 'HCS323304', 'category' => 'core'],
                ['name' => 'Provide care and support to elderly', 'unit_code' => 'HCS323305', 'category' => 'core'],
                ['name' => 'Provide care and support to people with special needs', 'unit_code' => 'HCS323306', 'category' => 'core'],
                ['name' => 'Maintain healthy and safe environment', 'unit_code' => 'HCS323307', 'category' => 'core'],
                ['name' => 'Respond to emergency', 'unit_code' => 'HCS323308', 'category' => 'core'],
                ['name' => 'Clean living room, dining room, bedrooms, toilet and bathroom', 'unit_code' => 'HCS323309', 'category' => 'core'],
                ['name' => 'Wash and iron clothes, linen and fabric', 'unit_code' => 'HCS323310', 'category' => 'core'],
                ['name' => 'Prepare hot and cold meals', 'unit_code' => 'HCS323311', 'category' => 'core'],
            ],
            'CAREGIVING (ELDERLY) NC II' => [
                ['name' => 'Participate in workplace communication', 'unit_code' => '400311210', 'category' => 'basic'],
                ['name' => 'Work in a team environment', 'unit_code' => '400311211', 'category' => 'basic'],
                ['name' => 'Solve/address general workplace problems', 'unit_code' => '400311212', 'category' => 'basic'],
                ['name' => 'Develop career and life decisions', 'unit_code' => '400311214', 'category' => 'basic'],
                ['name' => 'Contribute to workplace innovation', 'unit_code' => '400311213', 'category' => 'basic'],
                ['name' => 'Present relevant information', 'unit_code' => '400311215', 'category' => 'basic'],
                ['name' => 'Practice occupational safety and health policies and procedures', 'unit_code' => '400311216', 'category' => 'basic'],
                ['name' => 'Exercise efficient and effective sustainable practices in the workplace', 'unit_code' => '400311217', 'category' => 'basic'],
                ['name' => 'Practice entrepreneurial skills in the workplace', 'unit_code' => '400311218', 'category' => 'basic'],
                // COMMON
                ['name' => 'Implement and monitor infection control policies and procedures', 'unit_code' => 'HCS323201', 'category' => 'common'],
                ['name' => 'Respond effectively to difficult/challenging behavior', 'unit_code' => 'HCS323202', 'category' => 'common'],
                ['name' => 'Apply basic first aid', 'unit_code' => 'HCS323203', 'category' => 'common'],
                ['name' => 'Maintain high standard of patient services', 'unit_code' => 'HCS323204', 'category' => 'common'],
                // CORE
                ['name' => 'Develop the ability to recognize aging process', 'unit_code' => 'HHC532320', 'category' => 'core'],
                ['name' => 'Participate in the implementation and monitoring of client\'s care plan', 'unit_code' => 'HHC532321', 'category' => 'core'],
                ['name' => 'Perform caring skills', 'unit_code' => 'HHC532322', 'category' => 'core'],
                ['name' => 'Perform specialty care procedures', 'unit_code' => 'HHC532323', 'category' => 'core'],
                ['name' => 'Assist client in administering prescribed medication', 'unit_code' => 'HHC532324', 'category' => 'core'],
            ],
            'HEALTH CARE SERVICES NC II' => [
                ['name' => 'Participate in workplace communication', 'unit_code' => '500311105', 'category' => 'basic'],
                ['name' => 'Work in a team environment', 'unit_code' => '500311106', 'category' => 'basic'],
                ['name' => 'Practice career professionalism', 'unit_code' => '500311107', 'category' => 'basic'],
                ['name' => 'Practice occupational health and safety procedures', 'unit_code' => '500311108', 'category' => 'basic'],
                // COMMON
                ['name' => 'Implement and monitor infection control policies and procedures', 'unit_code' => 'HCS323201', 'category' => 'common'],
                ['name' => 'Respond effectively to difficult/challenging behavior', 'unit_code' => 'HCS323202', 'category' => 'common'],
                ['name' => 'Apply basic first aid', 'unit_code' => 'HCS323203', 'category' => 'common'],
                ['name' => 'Maintain high standard of patient services', 'unit_code' => 'HCS323204', 'category' => 'common'],
                // CORE
                ['name' => 'Prepare and maintain beds', 'unit_code' => 'HCS323314', 'category' => 'core'],
                ['name' => 'Collect and maintain linen stocks at end-users location', 'unit_code' => 'HCS323315', 'category' => 'core'],
                ['name' => 'Assist in patient mobility', 'unit_code' => 'HCS323316', 'category' => 'core'],
                ['name' => 'Assist in transporting patients', 'unit_code' => 'HCS323317', 'category' => 'core'],
                ['name' => 'Assist in bio-psychosocial support care of patients', 'unit_code' => 'HCS323318', 'category' => 'core'],
                ['name' => 'Handle waste in a health care environment', 'unit_code' => 'HCS323319', 'category' => 'core'],
            ],
        ];

        // Clear existing attachments to avoid duplicates on re-run
        // Optional: only if you want fresh data every time
        // DB::table('program_subject')->truncate();

        foreach ($subjectsByProgram as $programName => $subjects) {
            $program = $programModels[$programName];

            foreach ($subjects as $subjectData) {
                // Create a NEW subject every time — no updateOrCreate on unit_code
                $subject = Subject::create([
                    'name'       => $subjectData['name'],
                    'unit_code'  => $subjectData['unit_code'],
                    'category'   => $subjectData['category'],
                    'archived'   => false,
                ]);

                // Attach to this program only
                $program->subjects()->attach($subject->id);
            }
        }

        $this->command->info('Programs and unique subjects per program seeded successfully!');
    }
}