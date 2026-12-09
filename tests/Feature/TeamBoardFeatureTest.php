<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TeamBoardFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_cannot_access_internal_pages(): void
    {
        $this->get('/employees')->assertRedirect('/login');
        $this->get('/announcements')->assertRedirect('/login');
        $this->get('/documents')->assertRedirect('/login');
    }

    public function test_authenticated_user_can_view_and_search_employee_directory(): void
    {
        $user = User::factory()->create(['name' => 'Sarah Ndi', 'department' => 'Human Resources']);

        $this->actingAs($user)
            ->get('/employees?search=Sarah')
            ->assertStatus(200)
            ->assertSee('Sarah Ndi');
    }

    public function test_authenticated_user_can_post_announcement(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/announcements', [
                'title' => 'Quarterly Townhall',
                'category' => 'General',
                'body' => 'All staff are invited to attend.',
                'is_pinned' => 1,
            ])
            ->assertRedirect('/announcements');

        $this->assertDatabaseHas('announcements', [
            'title' => 'Quarterly Townhall',
            'user_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_upload_document(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/documents', [
                'title' => 'Staff Handbook',
                'description' => 'Company policies',
                'file' => UploadedFile::fake()->create('handbook.pdf', 100, 'application/pdf'),
            ])
            ->assertRedirect('/documents');

        $this->assertDatabaseHas('documents', [
            'title' => 'Staff Handbook',
            'file_type' => 'PDF',
        ]);
    }
}
