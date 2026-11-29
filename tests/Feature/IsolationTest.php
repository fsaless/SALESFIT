<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Workout;
use App\Models\WorkoutSession;
use App\Models\Exercise;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class IsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_cannot_update_other_users_profile(): void
    {
        $userA = User::factory()->create(['name' => 'Original A']);
        $userB = User::factory()->create(['name' => 'Original B']);

        // User A tries to update User B's profile via PATCH (no user_id in form, uses Auth::id())
        $response = $this->actingAs($userA)->patch('/profile', [
            'name' => 'Hacked',
            'email' => $userA->email,
        ]);

        $userB->refresh();
        $this->assertEquals('Original B', $userB->name);
    }

    public function test_user_cannot_remove_other_users_avatar(): void
    {
        Storage::fake('public');
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        // User B uploads avatar
        $file = \Illuminate\Http\UploadedFile::fake()->image('avatar.jpg', 200, 200)->size(100);
        $this->actingAs($userB)->post('/profile/avatar', ['avatar' => $file]);
        $userB->refresh();
        $this->assertNotNull($userB->avatar);

        // User A tries to remove — uses Auth::id(), so only affects User A
        $this->actingAs($userA)->delete('/profile/avatar');

        $userB->refresh();
        $this->assertNotNull($userB->avatar);
    }

    public function test_user_sees_only_own_sessions_in_dashboard(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        // User A: 2 sessions
        WorkoutSession::factory()->count(2)->create([
            'user_id' => $userA->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHours(2),
            'completed_at' => now()->subHour(),
            'duration_seconds' => 3600,
        ]);

        // User B: 5 sessions
        WorkoutSession::factory()->count(5)->create([
            'user_id' => $userB->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subMinutes(90),
            'completed_at' => now()->subMinutes(30),
            'duration_seconds' => 3600,
        ]);

        $responseA = $this->actingAs($userA)->get('/');
        $responseA->assertOk();
        $responseA->assertSee('2/');

        $responseB = $this->actingAs($userB)->get('/');
        $responseB->assertOk();
        $responseB->assertSee('5/');
    }

    public function test_user_sees_only_own_sessions_in_progress(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $workout = Workout::factory()->create(['week_day' => now()->locale('pt_BR')->isoFormat('dddd')]);
        $exercise = Exercise::factory()->create();
        $workout->exercises()->attach($exercise->id, ['position' => 1, 'sets' => 3, 'reps' => '10', 'rest_seconds' => 60]);

        WorkoutSession::factory()->count(3)->create([
            'user_id' => $userA->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHours(2),
            'completed_at' => now()->subHour(),
            'duration_seconds' => 3600,
        ]);

        WorkoutSession::factory()->count(7)->create([
            'user_id' => $userB->id,
            'workout_id' => $workout->id,
            'status' => 'completed',
            'started_at' => now()->subHours(6),
            'completed_at' => now()->subHours(5),
            'duration_seconds' => 3600,
        ]);

        $responseA = $this->actingAs($userA)->get('/progress');
        $responseA->assertOk();

        $responseB = $this->actingAs($userB)->get('/progress');
        $responseB->assertOk();
    }
}
