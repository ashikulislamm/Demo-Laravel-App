<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoutingTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_redirects_guests_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_home_redirects_logged_in_users_to_profile(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertRedirect('/profile');
    }

    public function test_guest_only_pages_send_logged_in_users_to_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/login')->assertRedirect('/profile');
        $this->actingAs($user)->get('/register')->assertRedirect('/profile');
    }

    public function test_protected_pages_send_guests_to_login(): void
    {
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_each_page_has_its_own_title(): void
    {
        $app = config('app.name');

        $this->get('/login')->assertSee("<title>Login · {$app}</title>", false);
        $this->get('/register')->assertSee("<title>Register · {$app}</title>", false);

        $this->actingAs(User::factory()->create())
            ->get('/profile')
            ->assertSee("<title>Profile · {$app}</title>", false);
    }

    public function test_login_and_register_link_to_each_other(): void
    {
        $this->get('/login')->assertSee('href="'.route('register').'"', false);
        $this->get('/register')->assertSee('href="'.route('login').'"', false);
    }

    public function test_pages_include_a_mobile_viewport_meta_tag(): void
    {
        $this->get('/login')->assertSee('<meta name="viewport" content="width=device-width, initial-scale=1">', false);
    }

    public function test_design_preview_is_available_outside_production(): void
    {
        // Registered only when ! app()->isProduction() (routes/web.php).
        $this->assertFalse($this->app->isProduction());
        $this->get('/design')->assertOk();
    }
}
