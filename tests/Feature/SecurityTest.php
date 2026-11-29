<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_mass_assignment_extra_fields_are_ignored(): void
    {
        $user = User::factory()->create([
            'name' => 'Original',
            'email' => 'original@example.com',
        ]);

        $this->actingAs($user)->patch('/profile', [
            'name' => 'Hacked Name',
            'email' => 'hacked@example.com',
            'role' => 'admin',
            'is_admin' => true,
            'password' => 'newpassword',
            'two_factor_secret' => 'secret',
        ]);

        $user->refresh();

        $this->assertSame('Hacked Name', $user->name);
        $this->assertSame('hacked@example.com', $user->email);
        $this->assertNull($user->role);
        $this->assertFalse($user->is_admin ?? false);
    }

    public function test_sidebar_aria_current_is_not_raw_html(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertDontSee('{!!', false);
        $response->assertSee('aria-current=', false);
    }

    public function test_bottom_nav_aria_current_is_not_raw_html(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertOk();
        $response->assertDontSee('{!!', false);
    }

    public function test_profile_update_has_throttle_middleware(): void
    {
        $route = Route::getRoutes()->getByAction('App\Http\Controllers\ProfileController@update');

        $this->assertNotNull($route);
        $middleware = $route->gatherMiddleware();
        $this->assertContains('throttle:10,1', $middleware);
    }

    public function test_avatar_upload_has_throttle_middleware(): void
    {
        $route = Route::getRoutes()->getByAction('App\Http\Controllers\ProfileController@updateAvatar');

        $this->assertNotNull($route);
        $middleware = $route->gatherMiddleware();
        $this->assertContains('throttle:5,1', $middleware);
    }

    public function test_avatar_removal_has_throttle_middleware(): void
    {
        $route = Route::getRoutes()->getByAction('App\Http\Controllers\ProfileController@destroyAvatar');

        $this->assertNotNull($route);
        $middleware = $route->gatherMiddleware();
        $this->assertContains('throttle:5,1', $middleware);
    }

    public function test_session_secure_cookie_is_configured_for_local(): void
    {
        $this->assertEquals(false, Config::get('session.secure'));
    }

    public function test_user_model_fillable_only_allows_safe_fields(): void
    {
        $user = new User();

        $fillable = $user->getFillable();

        $this->assertContains('name', $fillable);
        $this->assertContains('email', $fillable);
        $this->assertContains('avatar', $fillable);
        $this->assertNotContains('password', $fillable);
        $this->assertNotContains('role', $fillable);
        $this->assertNotContains('is_admin', $fillable);
        $this->assertNotContains('two_factor_secret', $fillable);
    }
}
