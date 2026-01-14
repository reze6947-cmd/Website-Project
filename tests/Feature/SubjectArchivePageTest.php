<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Subject;

class SubjectArchivePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_archived_subjects_page_shows_archived_subjects()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $subject = Subject::create(['name' => 'ArchivedSub', 'unit_code' => 'AS1', 'archived' => true]);

        $response = $this->get(route('hr.subjects.archived'));
        $response->assertStatus(200);
        $response->assertSee('ArchivedSub');
    }
}
