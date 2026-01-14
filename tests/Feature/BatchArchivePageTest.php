<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\Hr;
use App\Models\Batch;

class BatchArchivePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_archived_batches_page_shows_archived_batches()
    {
        $hr = Hr::create(['name' => 'HR', 'email' => 'hr@example.com', 'password' => 'pass']);
        $this->actingAs($hr, 'hr');

        $batch = Batch::create(['name' => 'ArchivedBatch', 'archived' => true]);

        $response = $this->get(route('hr.batches.archived'));
        $response->assertStatus(200);
        $response->assertSee('ArchivedBatch');
    }
}
