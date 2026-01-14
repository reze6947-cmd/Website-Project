<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Batch;

class BatchRestoreTest extends TestCase
{
    use RefreshDatabase;

    public function test_restoring_archived_batch_sets_archived_false()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $batch = Batch::create(['name' => 'ToRestoreBatch', 'archived' => true]);

        $response = $this->post(route('hr.batches.restore', $batch->id));
        $response->assertRedirect(route('hr.batches.archived'));

        $this->assertDatabaseHas('batches', ['id' => $batch->id, 'archived' => false]);
    }
}
