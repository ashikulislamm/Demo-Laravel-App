<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_log_out(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionHas('status', 'You have been logged out.');

        $this->assertGuest();
    }

    public function test_profile_redirects_to_login_after_logout(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout');

        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_logout_message_is_shown_on_the_login_page(): void
    {
        $this->actingAs(User::factory()->create())
            ->followingRedirects()
            ->post('/logout')
            ->assertOk()
            ->assertSee('You have been logged out.')
            ->assertSee('alert alert-success', false);
    }

    public function test_logout_invalidates_the_session(): void
    {
        $this->actingAs(User::factory()->create())
            ->withSession(['secret' => 'value'])
            ->post('/logout');

        $this->assertNull(session('secret'));
    }

    public function test_logout_rotates_the_remember_token(): void
    {
        $user = User::factory()->create(['remember_token' => 'old-remember-token']);

        $this->actingAs($user)->post('/logout');

        // A stolen "remember me" cookie carrying the old token can no longer log anyone in.
        $this->assertNotSame('old-remember-token', $user->fresh()->remember_token);
    }

    public function test_logout_requires_post(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/logout')
            ->assertMethodNotAllowed();

        $this->assertAuthenticated();
    }

    public function test_guests_cannot_hit_logout(): void
    {
        $this->post('/logout')->assertRedirect('/login');
    }

    public function test_both_logout_buttons_post_to_the_logout_route(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/profile')
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('<button type="submit" class="navbar-link">Logout</button>', false)
            ->assertSee('btn btn-secondary btn-full', false);
    }
}
