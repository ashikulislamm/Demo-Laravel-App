{{--
    Main application layout.

    - Livewire full-page components use it automatically (config: livewire.component_layout = 'layouts::app').
    - Plain Blade pages use it as <x-layouts::app title="Page title"> ... </x-layouts::app>.
    - Pass a page title via the `title` prop (Blade) or the #[Title('...')] attribute (Livewire).
--}}
@props(['title' => null, 'align' => 'center'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' · '.config('app.name') : config('app.name') }}</title>

        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @livewireStyles
    </head>
    <body>
        <header class="navbar">
            <div class="app-container navbar-inner">
                <a href="{{ route('home') }}" class="navbar-brand">{{ config('app.name') }}</a>

                <nav class="navbar-links" aria-label="Main">
                    @guest
                        <a href="{{ route('login') }}" class="navbar-link" @if (request()->routeIs('login')) aria-current="page" @endif>Login</a>
                        <a href="{{ route('register') }}" class="navbar-link" @if (request()->routeIs('register')) aria-current="page" @endif>Register</a>
                    @endguest

                    @auth
                        <a href="{{ route('profile') }}" class="navbar-link" @if (request()->routeIs('profile')) aria-current="page" @endif>Profile</a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="navbar-link">Logout</button>
                        </form>
                    @endauth
                </nav>
            </div>
        </header>

        <main @class(['page', 'page-top' => $align === 'top'])>
            {{-- One-off flash messages. They hide as soon as the user submits a form, so a stale
                 "You have been logged out." never sits next to a new error from a Livewire form. --}}
            @if (session('status'))
                <div class="flash" x-data="{ show: true }" x-show="show" x-on:submit.window="show = false">
                    <x-alert type="success">{{ session('status') }}</x-alert>
                </div>
            @endif

            @if (session('error'))
                <div class="flash" x-data="{ show: true }" x-show="show" x-on:submit.window="show = false">
                    <x-alert type="error">{{ session('error') }}</x-alert>
                </div>
            @endif

            {{ $slot }}
        </main>

        @livewireScripts
    </body>
</html>
