<x-card title="Welcome back" subtitle="Log in to your account.">
    <form wire:submit="login" class="card-body" novalidate>
        @error('credentials')
            <x-alert type="error">{{ $message }}</x-alert>
        @enderror

        <x-input
            name="email"
            type="email"
            label="Email"
            wire:model="email"
            autocomplete="email"
            autofocus
            required
        />

        <x-input
            name="password"
            type="password"
            label="Password"
            wire:model="password"
            autocomplete="current-password"
            required
        />

        <label class="checkbox">
            <input type="checkbox" name="remember" wire:model="remember">
            Remember me
        </label>

        <x-button full loading="login">Log in</x-button>
    </form>

    <x-slot:footer>
        No account yet? <x-button variant="link" href="{{ route('register') }}">Create one</x-button>
    </x-slot:footer>
</x-card>
