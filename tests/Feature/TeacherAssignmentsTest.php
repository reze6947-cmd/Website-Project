<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Teacher;
use App\Models\Subject;
use App\Models\Batch;
use App\Models\TeacherSubjectBatch;

class TeacherAssignmentsTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_update_assignment_to_different_batch_and_subject()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $teacher = Teacher::create(['name' => 'T', 'email' => 't@example.com', 'password' => 'pass']);

        $subject1 = new Subject(['name' => 'Subj A']);
        $subject1->unit_code = 'SUBJA1';
        $subject1->save();
        $batch1 = Batch::create(['name' => 'Batch A', 'subject_id' => $subject1->id]);

        $subject2 = new Subject(['name' => 'Subj B']);
        $subject2->unit_code = 'SUBJB1';
        $subject2->save();
        $batch2 = Batch::create(['name' => 'Batch B', 'subject_id' => $subject2->id]);

        // Initial assignment
        $assignment = TeacherSubjectBatch::create([
            'teacher_id' => $teacher->id,
            'subject_id' => $subject1->id,
            'batch_id' => $batch1->id,
        ]);

        $this->actingAs($hr, 'hr');

        $response = $this->patch("/hr/teachers/{$teacher->id}/assignments/{$assignment->id}", [
            'subject_id' => $subject2->id,
            'batch_id' => $batch2->id,
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('teacher_subject_batches', [
            'id' => $assignment->id,
            'teacher_id' => $teacher->id,
            'subject_id' => $subject2->id,
            'batch_id' => $batch2->id,
        ]);
    }

    public function test_cannot_update_assignment_to_duplicate_pair()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr2@example.com', 'password' => 'pass']);
        $teacher = Teacher::create(['name' => 'T2', 'email' => 't2@example.com', 'password' => 'pass']);

        $subject1 = new Subject(['name' => 'Subj X']);
        $subject1->unit_code = 'SUBJX1';
        $subject1->save();
        $batch1 = Batch::create(['name' => 'Batch X', 'subject_id' => $subject1->id]);

        $subject2 = new Subject(['name' => 'Subj Y']);
        $subject2->unit_code = 'SUBJY1';
        $subject2->save();
        $batch2 = Batch::create(['name' => 'Batch Y', 'subject_id' => $subject2->id]);

        $a = TeacherSubjectBatch::create(['teacher_id' => $teacher->id, 'subject_id' => $subject1->id, 'batch_id' => $batch1->id]);
        $b = TeacherSubjectBatch::create(['teacher_id' => $teacher->id, 'subject_id' => $subject2->id, 'batch_id' => $batch2->id]);

        $this->actingAs($hr, 'hr');

        // Attempt to change A to B's pair -> should fail
        $response = $this->from("/hr/teachers")->patch("/hr/teachers/{$teacher->id}/assignments/{$a->id}", [
            'subject_id' => $subject2->id,
            'batch_id' => $batch2->id,
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('error');

        // Ensure original records unchanged
        $this->assertDatabaseHas('teacher_subject_batches', ['id' => $a->id, 'subject_id' => $subject1->id, 'batch_id' => $batch1->id]);
        $this->assertDatabaseHas('teacher_subject_batches', ['id' => $b->id, 'subject_id' => $subject2->id, 'batch_id' => $batch2->id]);
    }
}
