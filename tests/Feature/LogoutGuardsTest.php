<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Teacher;

class LogoutGuardsTest extends TestCase
{
    use RefreshDatabase;

    public function test_logging_out_hr_does_not_logout_teacher()
    {
        // Create users
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $teacher = Teacher::create(['name' => 'T', 'email' => 't@example.com', 'password' => 'pass']);

        // Authenticate both guards in the same session
        $this->actingAs($hr, 'hr');
        $this->actingAs($teacher, 'teacher');

        // Confirm both are authenticated
        $this->assertAuthenticatedAs($hr, 'hr');
        $this->assertAuthenticatedAs($teacher, 'teacher');

        // Logout HR
        $this->post(route('hr.logout'));

        // HR should be logged out, teacher should still be authenticated
        $this->assertGuest('hr');
        $this->assertAuthenticatedAs($teacher, 'teacher');
    }

    public function test_logging_out_teacher_does_not_logout_hr()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr2@example.com', 'password' => 'pass']);
        $teacher = Teacher::create(['name' => 'T', 'email' => 't2@example.com', 'password' => 'pass']);

        $this->actingAs($hr, 'hr');
        $this->actingAs($teacher, 'teacher');

        $this->assertAuthenticatedAs($hr, 'hr');
        $this->assertAuthenticatedAs($teacher, 'teacher');

        // Logout teacher
        $this->post(route('teacher.logout'));

        $this->assertGuest('teacher');
        $this->assertAuthenticatedAs($hr, 'hr');
    }
}
