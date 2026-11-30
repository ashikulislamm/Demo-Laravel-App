<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * The full journey from Phases.md, in one test:
 * register → profile → logout → login → bad login.
 */
class AuthJourneyTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_profile_logout_login_bad_login(): void
    {
        // 1. Register
        Livewire::test(Register::class)
            ->set('name', 'Journey User')
            ->set('email', 'journey@example.com')
            ->set('password', 'journey-password')
            ->set('password_confirmation', 'journey-password')
            ->call('register')
            ->assertRedirect('/profile');

        $user = User::where('email', 'journey@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($user);

        // 2. Profile shows the new user's details
        $this->get('/profile')
            ->assertOk()
            ->assertSee('Journey User')
            ->assertSee('journey@example.com');

        // 3. Logout
        $this->post('/logout')
            ->assertRedirect('/login')
            ->assertSessionHas('status', 'You have been logged out.');
        $this->assertGuest();
        $this->get('/profile')->assertRedirect('/login');

        // 4. Log back in
        Livewire::test(Login::class)
            ->set('email', 'journey@example.com')
            ->set('password', 'journey-password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect('/profile');
        $this->assertAuthenticatedAs($user);

        // 5. Bad login (after logging out again)
        $this->post('/logout');

        Livewire::test(Login::class)
            ->set('email', 'journey@example.com')
            ->set('password', 'not-the-password')
            ->call('login')
            ->assertHasErrors('credentials')
            ->assertSee('These credentials do not match our records.')
            ->assertNoRedirect();
        $this->assertGuest();
    }
}
