<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Batch;

class BatchManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_hr_can_create_batch()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $response = $this->post(route('hr.batches.store'), ['name' => 'New Batch']);
        $response->assertRedirect(route('hr.batches'));

        $this->assertDatabaseHas('batches', ['name' => 'New Batch']);
    }

    public function test_hr_can_edit_batch()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr2@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $subject = \App\Models\Subject::create(['name' => 'Subject A', 'unit_code' => 'SUBA1']);
        $batch = Batch::create(['name' => 'Initial Batch', 'subject_id' => $subject->id]);

        $response = $this->put(route('hr.batches.update', $batch->id), ['name' => 'Updated Batch', 'subject_id' => $subject->id]);
        $response->assertRedirect(route('hr.batches'));

        $this->assertDatabaseHas('batches', ['id' => $batch->id, 'name' => 'Updated Batch']);
    }
}
