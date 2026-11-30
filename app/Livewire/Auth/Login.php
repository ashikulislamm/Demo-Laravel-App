<?php

namespace App\Livewire\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Login')]
class Login extends Component
{
    /** Failed attempts allowed per email + IP before lock-out. */
    public const MAX_ATTEMPTS = 5;

    /** Lock-out window in seconds. */
    public const DECAY_SECONDS = 60;

    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    /**
     * @return array<string, mixed>
     */
    protected function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ];
    }

    public function login(): void
    {
        $this->email = Str::lower(trim($this->email));

        $this->validate();

        if (RateLimiter::tooManyAttempts($this->throttleKey(), self::MAX_ATTEMPTS)) {
            event(new Lockout(request()));

            $this->reset('password');
            $this->addError('credentials', __('auth.throttle', [
                'seconds' => RateLimiter::availableIn($this->throttleKey()),
            ]));

            return;
        }

        if (! Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            RateLimiter::hit($this->throttleKey(), self::DECAY_SECONDS);

            // Generic message: never reveal whether the email or the password was wrong.
            $this->reset('password');
            $this->addError('credentials', __('auth.failed'));

            return;
        }

        RateLimiter::clear($this->throttleKey());
        session()->regenerate();

        $this->redirectIntended('/profile');
    }

    protected function throttleKey(): string
    {
        return Str::transliterate($this->email.'|'.request()->ip());
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
