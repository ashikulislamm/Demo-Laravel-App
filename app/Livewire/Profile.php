<?php

namespace App\Livewire;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Title('Profile')]
class Profile extends Component
{
    /**
     * The logged-in user. Always read from the session — never from client input —
     * so a user can only ever see their own details.
     */
    #[Computed]
    public function user(): User
    {
        return Auth::user();
    }

    #[Computed]
    public function initial(): string
    {
        $source = trim($this->user->name) !== '' ? $this->user->name : $this->user->email;

        return Str::upper(Str::substr(trim($source), 0, 1));
    }

    /** Joined date as DD Month YYYY, shown in the display timezone (Asia/Dhaka by default). */
    #[Computed]
    public function joined(): string
    {
        return $this->user->created_at
            ?->copy()
            ->timezone(config('app.display_timezone'))
            ->format('d F Y') ?? '—';
    }

    public function render()
    {
        return view('livewire.profile');
    }
}
