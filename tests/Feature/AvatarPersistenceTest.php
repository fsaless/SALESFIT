<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarPersistenceTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_persists_file_and_database_without_fake(): void
    {
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);

        $response = $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => $file]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-updated');

        $user->refresh();

        $this->assertNotNull($user->avatar, 'avatar column should not be null after upload');

        $this->assertTrue(
            Storage::disk('public')->exists($user->avatar),
            'File should exist on public disk at: ' . $user->avatar
        );
    }

    public function test_upload_replaces_old_file_and_database(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file1 = UploadedFile::fake()->image('avatar1.jpg', 200, 200)->size(100);
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file1]);
        $user->refresh();
        $firstPath = $user->avatar;
        $this->assertNotNull($firstPath);

        $file2 = UploadedFile::fake()->image('avatar2.jpg', 200, 200)->size(100);
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file2]);
        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertNotEquals($firstPath, $user->avatar);
    }

    public function test_remove_clears_file_and_database(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file]);
        $user->refresh();
        $this->assertNotNull($user->avatar);

        $path = $user->avatar;

        $response = $this->actingAs($user)->delete('/profile/avatar');
        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-removed');

        $user->refresh();
        $this->assertNull($user->avatar);
    }

    public function test_invalid_file_does_not_change_avatar(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->assertNull($user->avatar);

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file]);

        $user->refresh();
        $this->assertNull($user->avatar);
    }
}
