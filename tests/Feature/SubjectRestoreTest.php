<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Subject;

class SubjectRestoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_restoring_archived_subject_sets_archived_false()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $subject = Subject::create(['name' => 'ToRestore', 'unit_code' => 'TR1', 'archived' => true]);

        $response = $this->post(route('hr.subjects.restore', $subject->id));
        $response->assertRedirect(route('hr.subjects.archived'));

        $this->assertDatabaseHas('subjects', ['id' => $subject->id, 'archived' => false]);
    }
}
