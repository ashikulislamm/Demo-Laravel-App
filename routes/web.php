<?php

use App\Actions\Logout;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// Home: send logged-in users to their profile, everyone else to the login page.
Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('profile')
        : redirect()->route('login');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::livewire('/register', Register::class)->name('register');
    Route::livewire('/login', Login::class)->name('login');
});

Route::middleware('auth')->group(function () {
    Route::livewire('/profile', Profile::class)->name('profile');
    Route::post('/logout', Logout::class)->name('logout');
});

// Component showcase from Phase 3 — available outside production only.
if (! app()->isProduction()) {
    Route::view('/design', 'design-preview')->name('design');
}
