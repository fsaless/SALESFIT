<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileAvatarTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_jpeg_avatar_succeeds(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);

        $response = $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => $file]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-updated');

        $user->refresh();
        $this->assertNotNull($user->avatar);
        $this->assertStringContainsString('avatars/', $user->avatar);
    }

    public function test_upload_png_avatar_succeeds(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.png', 200, 200)->size(100)->mimeType('image/png');

        $response = $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => $file]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-updated');
    }

    public function test_upload_webp_avatar_succeeds(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.webp', 200, 200)->size(100)->mimeType('image/webp');

        $response = $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => $file]);

        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-updated');
    }

    public function test_upload_rejects_file_over_2mb(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(3000);

        $response = $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => $file]);

        $response->assertSessionHasErrors('avatar');
    }

    public function test_upload_rejects_non_image_file(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $file = UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $response = $this->actingAs($user)
            ->post('/profile/avatar', ['avatar' => $file]);

        $response->assertSessionHasErrors('avatar');
    }

    public function test_remove_avatar_succeeds(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Upload first
        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file]);
        $user->refresh();
        $this->assertNotNull($user->avatar);

        // Remove
        $response = $this->actingAs($user)->delete('/profile/avatar');
        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-removed');

        $user->refresh();
        $this->assertNull($user->avatar);
    }

    public function test_replace_existing_avatar_succeeds(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        // Upload first avatar
        $file1 = UploadedFile::fake()->image('avatar1.jpg', 200, 200)->size(100);
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file1]);
        $user->refresh();
        $firstPath = $user->avatar;

        // Replace with second avatar
        $file2 = UploadedFile::fake()->image('avatar2.jpg', 200, 200)->size(100);
        $this->actingAs($user)->post('/profile/avatar', ['avatar' => $file2]);
        $user->refresh();

        $this->assertNotNull($user->avatar);
        $this->assertNotEquals($firstPath, $user->avatar);
    }

    public function test_remove_avatar_without_avatar_succeeds(): void
    {
        $user = User::factory()->create();
        $this->assertNull($user->avatar);

        $response = $this->actingAs($user)->delete('/profile/avatar');
        $response->assertRedirect();
        $response->assertSessionHas('status', 'avatar-removed');
    }

    public function test_avatar_upload_requires_authentication(): void
    {
        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);

        $response = $this->post('/profile/avatar', ['avatar' => $file]);
        $response->assertStatus(302);
    }

    public function test_avatar_removal_requires_authentication(): void
    {
        $response = $this->delete('/profile/avatar');
        $response->assertStatus(302);
    }

    public function test_user_avatar_isolation(): void
    {
        Storage::fake('public');
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // User A uploads avatar
        $file = UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);
        $this->actingAs($userA)->post('/profile/avatar', ['avatar' => $file]);
        $userA->refresh();

        // User B should not have avatar
        $userB->refresh();
        $this->assertNull($userB->avatar);

        // User B removes — should not affect User A
        $this->actingAs($userB)->delete('/profile/avatar');
        $userA->refresh();
        $this->assertNotNull($userA->avatar);
    }
}
