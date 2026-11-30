<?php

namespace Tests\Feature;

use App\Livewire\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/profile')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_logged_in_user_sees_their_own_details(): void
    {
        $user = User::factory()->create([
            'name' => 'jane Doe',
            'email' => 'jane@example.com',
            'created_at' => Carbon::parse('2026-11-05 10:00:00', 'UTC'),
        ]);

        $this->actingAs($user)
            ->get('/profile')
            ->assertOk()
            ->assertSeeLivewire(Profile::class)
            ->assertSee('<title>Profile · '.config('app.name').'</title>', false)
            ->assertSee('jane Doe')
            ->assertSee('jane@example.com')
            ->assertSee('05 November 2026')
            ->assertSeeInOrder(['class="avatar"', 'J'], false);
    }

    public function test_user_never_sees_another_users_details(): void
    {
        $other = User::factory()->create(['name' => 'Other Person', 'email' => 'other@example.com']);
        $me = User::factory()->create(['name' => 'Me Myself', 'email' => 'me@example.com']);

        $this->actingAs($me)
            ->get('/profile')
            ->assertSee('me@example.com')
            ->assertDontSee('other@example.com')
            ->assertDontSee('Other Person');
    }

    public function test_joined_date_uses_the_display_timezone(): void
    {
        // 20:00 UTC on 30 November is already 1 December in Dhaka (UTC+6).
        $user = User::factory()->create(['created_at' => Carbon::parse('2026-11-30 20:00:00', 'UTC')]);

        $this->actingAs($user);

        Livewire::test(Profile::class)
            ->assertSee('01 December 2026')
            ->assertDontSee('30 November 2026');
    }

    public function test_profile_card_has_a_logout_button(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/profile')
            ->assertSee('btn btn-secondary btn-full', false)
            ->assertSee('action="'.url('/logout').'"', false);
    }

    public function test_login_then_return_to_profile_via_intended_redirect(): void
    {
        $this->get('/profile')->assertRedirect('/login');

        $this->assertSame(url('/profile'), session('url.intended'));
    }
}
