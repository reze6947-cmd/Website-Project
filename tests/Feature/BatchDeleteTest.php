<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Batch;

class BatchDeleteTest extends TestCase
{
    use RefreshDatabase;

    public function test_delete_archives_then_deletes_batch()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $batch = Batch::create(['name' => 'ToDelete']);

        $response = $this->delete(route('hr.batches.destroy', $batch->id));
        $response->assertRedirect(route('hr.batches'));

        $this->assertDatabaseMissing('batches', ['id' => $batch->id]);
    }
}
