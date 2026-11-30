<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_login_and_register_links(): void
    {
        $this->get('/design')
            ->assertOk()
            ->assertSee('<title>Design preview · '.config('app.name').'</title>', false)
            ->assertSee('Login')
            ->assertSee('Register')
            ->assertDontSee('Logout');
    }

    public function test_authenticated_user_sees_profile_and_logout(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/design')
            ->assertOk()
            ->assertSee('Profile')
            ->assertSee('Logout')
            ->assertDontSee('href="'.url('/login').'"', false);
    }

    public function test_components_render_with_theme_classes(): void
    {
        $this->get('/design')
            ->assertSee('class="card card-profile"', false)
            ->assertSee('btn btn-primary btn-full', false)
            ->assertSee('btn btn-secondary btn-full', false)
            ->assertSee('alert alert-success', false)
            ->assertSee('alert alert-error', false)
            ->assertSee('input input-error', false)
            ->assertSee('Please enter a valid email address.');
    }

    public function test_flash_status_message_is_shown(): void
    {
        $this->withSession(['status' => 'You have been logged out.'])
            ->get('/design')
            ->assertSee('You have been logged out.');
    }

    /** Regression (Phase 9 walkthrough): a stale success flash must not stay next to a new form error. */
    public function test_flash_message_hides_when_a_form_is_submitted(): void
    {
        $this->withSession(['status' => 'You have been logged out.'])
            ->get('/login')
            ->assertSee('x-on:submit.window="show = false"', false);
    }
}
