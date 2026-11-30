<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Livewire\Livewire;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    private function user(): User
    {
        return User::factory()->create([
            'email' => 'jane@example.com',
            'password' => 'correct-password',
        ]);
    }

    public function test_login_page_renders_for_guests(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSeeLivewire(Login::class)
            ->assertSee('<title>Login · '.config('app.name').'</title>', false)
            ->assertSee('href="'.url('/register').'"', false);
    }

    public function test_login_page_redirects_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/login')
            ->assertRedirect('/profile');
    }

    public function test_user_can_log_in_with_correct_credentials(): void
    {
        $user = $this->user();

        Livewire::test(Login::class)
            ->set('email', ' Jane@Example.com ')
            ->set('password', 'correct-password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_to_the_intended_url(): void
    {
        $this->user();
        session()->put('url.intended', url('/profile?from=intended'));

        Livewire::test(Login::class)
            ->set('email', 'jane@example.com')
            ->set('password', 'correct-password')
            ->call('login')
            ->assertRedirect(url('/profile?from=intended'));
    }

    public function test_remember_me_sets_a_remember_token(): void
    {
        $user = $this->user();

        Livewire::test(Login::class)
            ->set('email', 'jane@example.com')
            ->set('password', 'correct-password')
            ->set('remember', true)
            ->call('login')
            ->assertHasNoErrors();

        $this->assertNotNull($user->fresh()->remember_token);
    }

    public function test_wrong_password_shows_a_generic_error(): void
    {
        $this->user();

        Livewire::test(Login::class)
            ->set('email', 'jane@example.com')
            ->set('password', 'wrong-password')
            ->call('login')
            ->assertHasErrors('credentials')
            ->assertSee('These credentials do not match our records.')
            ->assertSet('password', '')
            ->assertNoRedirect();

        $this->assertGuest();
    }

    public function test_unknown_email_shows_the_same_generic_error(): void
    {
        Livewire::test(Login::class)
            ->set('email', 'nobody@example.com')
            ->set('password', 'whatever-password')
            ->call('login')
            ->assertHasErrors('credentials')
            ->assertSee('These credentials do not match our records.');

        $this->assertGuest();
    }

    public function test_email_and_password_are_required(): void
    {
        Livewire::test(Login::class)
            ->call('login')
            ->assertHasErrors(['email' => 'required', 'password' => 'required']);
    }

    public function test_login_is_rate_limited_after_5_failed_attempts(): void
    {
        $this->user();
        $component = Livewire::test(Login::class);

        for ($i = 0; $i < Login::MAX_ATTEMPTS; $i++) {
            $component->set('email', 'jane@example.com')
                ->set('password', 'wrong-password')
                ->call('login');
        }

        // Even the correct password is refused while locked out.
        $component->set('email', 'jane@example.com')
            ->set('password', 'correct-password')
            ->call('login')
            ->assertHasErrors('credentials')
            ->assertSee('Too many login attempts.');

        $this->assertGuest();
    }

    public function test_successful_login_clears_failed_attempts(): void
    {
        $this->user();
        $key = 'jane@example.com|127.0.0.1';
        RateLimiter::hit($key);
        RateLimiter::hit($key);

        Livewire::test(Login::class)
            ->set('email', 'jane@example.com')
            ->set('password', 'correct-password')
            ->call('login')
            ->assertHasNoErrors();

        $this->assertSame(0, RateLimiter::attempts($key));
    }

    public function test_lockout_expires_after_60_seconds(): void
    {
        $this->user();
        $component = Livewire::test(Login::class);

        for ($i = 0; $i < Login::MAX_ATTEMPTS; $i++) {
            $component->set('email', 'jane@example.com')->set('password', 'wrong-password')->call('login');
        }

        $this->travel(Login::DECAY_SECONDS + 1)->seconds();

        $component->set('email', 'jane@example.com')
            ->set('password', 'correct-password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertAuthenticated();
    }

    public function test_lockout_event_is_dispatched(): void
    {
        Event::fake([Lockout::class]);
        $this->user();
        $component = Livewire::test(Login::class);

        for ($i = 0; $i <= Login::MAX_ATTEMPTS; $i++) {
            $component->set('email', 'jane@example.com')->set('password', 'wrong-password')->call('login');
        }

        Event::assertDispatched(Lockout::class);
    }

    /**
     * Checks the behaviour, not one line of code: Laravel's guard already migrates the session
     * on login, and Login::login() regenerates it again as defence in depth. Removing only the
     * explicit regenerate() call will NOT fail this test (confirmed by mutation check).
     */
    public function test_session_id_changes_on_login_to_prevent_fixation(): void
    {
        $this->user();
        $before = session()->getId();

        Livewire::test(Login::class)
            ->set('email', 'jane@example.com')
            ->set('password', 'correct-password')
            ->call('login');

        $this->assertNotSame($before, session()->getId());
    }

    public function test_submit_button_has_a_loading_state(): void
    {
        Livewire::test(Login::class)
            ->assertSeeHtml('wire:loading.attr="disabled" wire:target="login"')
            ->assertSee('Please wait…');
    }
}
