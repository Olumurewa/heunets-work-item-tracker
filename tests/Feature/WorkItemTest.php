<?php

namespace Tests\Feature;

use App\Models\WorkItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WorkItemTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_get_work_items(): void
    {
        // Create some work items
        WorkItem::create([
            'title' => 'Test Work Item 1',
            'description' => 'This is a test work item',
        ]);

        WorkItem::create([
            'title' => 'Test Work Item 2',
            'description' => 'This is another test work item',
        ]);

        // Make API request
        $response = $this->getJson('/api/work-items');

        // Assert response
        $response->assertStatus(200);
        $response->assertJsonCount(2);
        $response->assertJsonFragment([
            'title' => 'Test Work Item 1',
            'description' => 'This is a test work item',
        ]);
    }

    public function test_can_create_work_item(): void
    {
        $workItemData = [
            'title' => 'New Work Item',
            'description' => 'This is a new work item created via API',
        ];

        // Make API request
        $response = $this->postJson('/api/work-items', $workItemData);

        // Assert response
        $response->assertStatus(201);
        $response->assertJsonFragment($workItemData);

        // Assert database
        $this->assertDatabaseHas('work_items', $workItemData);
    }

    public function test_work_item_validation(): void
    {
        // Test missing title
        $response = $this->postJson('/api/work-items', [
            'description' => 'Missing title',
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title']);

        // Test missing description
        $response = $this->postJson('/api/work-items', [
            'title' => 'Missing description',
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['description']);

        // Test title too long
        $response = $this->postJson('/api/work-items', [
            'title' => str_repeat('a', 256),
            'description' => 'Valid description',
        ]);
        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['title']);
    }
}
