<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Subject;

class SubjectDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_archives_then_deletes_subject()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $subject = Subject::create(['name' => 'ToDelete', 'unit_code' => 'TD1']);

        $response = $this->delete(route('hr.subjects.destroy', $subject->id));
        $response->assertRedirect(route('hr.subjects'));

        $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
    }
}
