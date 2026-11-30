<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Tests\TestCase;

class PasswordToggleTest extends TestCase
{
    public function test_login_password_field_has_a_show_hide_toggle(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('x-bind:type="show ? \'text\' : \'password\'"', false)
            ->assertSee('aria-controls="password"', false)
            ->assertSee('aria-label="Show password"', false);
    }

    public function test_register_has_a_toggle_on_both_password_fields(): void
    {
        $html = $this->get('/register')->assertOk()->getContent();

        $this->assertSame(2, substr_count($html, 'class="input-toggle"'));
        $this->assertStringContainsString('aria-controls="password"', $html);
        $this->assertStringContainsString('aria-controls="password_confirmation"', $html);
    }

    public function test_password_field_still_renders_as_password_before_javascript_runs(): void
    {
        $html = Blade::render('<x-input name="pw" type="password" label="Password" />');

        $this->assertStringContainsString('type="password"', $html);
        $this->assertStringContainsString('x-cloak', $html); // toggle hidden until Alpine is ready
    }

    public function test_non_password_fields_have_no_toggle(): void
    {
        $html = Blade::render('<x-input name="email" type="email" label="Email" />');

        $this->assertStringNotContainsString('input-toggle', $html);
    }

    public function test_toggle_can_be_turned_off(): void
    {
        $html = Blade::render('<x-input name="pw" type="password" label="Password" :toggle="false" />');

        $this->assertStringNotContainsString('input-toggle', $html);
        $this->assertStringContainsString('type="password"', $html);
    }
}
