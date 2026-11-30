<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_page_renders_for_guests(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSeeLivewire(Register::class)
            ->assertSee('<title>Register · '.config('app.name').'</title>', false);
    }

    public function test_register_page_redirects_authenticated_users(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/register')
            ->assertRedirect('/profile');
    }

    public function test_user_can_register_and_is_logged_in(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Jane Doe')
            ->set('email', '  Jane@Example.com ')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register')
            ->assertHasNoErrors()
            ->assertRedirect('/profile');

        $user = User::where('email', 'jane@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('Jane Doe', $user->name);
        $this->assertNotSame('secret-password', $user->password);
        $this->assertTrue(Hash::check('secret-password', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_all_fields_are_required(): void
    {
        Livewire::test(Register::class)
            ->call('register')
            ->assertHasErrors([
                'name' => 'required',
                'email' => 'required',
                'password' => 'required',
            ]);

        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_email_must_be_valid(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'not-an-email')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register')
            ->assertHasErrors(['email' => 'email']);

        $this->assertGuest();
    }

    public function test_email_must_be_unique_ignoring_case(): void
    {
        User::factory()->create(['email' => 'jane@example.com']);

        Livewire::test(Register::class)
            ->set('name', 'Another Jane')
            ->set('email', 'JANE@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register')
            ->assertHasErrors(['email' => 'unique']);

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_password_must_be_at_least_8_characters(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('password', 'short')
            ->set('password_confirmation', 'short')
            ->call('register')
            ->assertHasErrors(['password' => 'min']);

        $this->assertGuest();
    }

    public function test_password_must_be_confirmed(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'different-password')
            ->call('register')
            ->assertHasErrors(['password' => 'confirmed']);

        $this->assertGuest();
    }

    public function test_errors_are_shown_inline_under_the_field(): void
    {
        Livewire::test(Register::class)
            ->set('email', 'not-an-email')
            ->call('register')
            ->assertSee('id="email-error"', false)
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_name_and_email_have_a_maximum_length(): void
    {
        Livewire::test(Register::class)
            ->set('name', str_repeat('a', 256))
            ->set('email', str_repeat('a', 250).'@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register')
            ->assertHasErrors(['name' => 'max', 'email' => 'max']);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_registered_event_is_dispatched(): void
    {
        Event::fake([Registered::class]);

        Livewire::test(Register::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register');

        Event::assertDispatched(Registered::class, fn ($e) => $e->user->email === 'jane@example.com');
    }

    /** Behavioural check — Auth::login() also migrates the session, so this guards the outcome, not one line. */
    public function test_session_is_regenerated_after_registering(): void
    {
        $before = session()->getId();

        Livewire::test(Register::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('password', 'secret-password')
            ->set('password_confirmation', 'secret-password')
            ->call('register');

        $this->assertNotSame($before, session()->getId());
    }

    public function test_submit_button_has_a_loading_state(): void
    {
        Livewire::test(Register::class)
            ->assertSeeHtml('wire:loading.attr="disabled" wire:target="register"')
            ->assertSee('Please wait…');
    }
}
