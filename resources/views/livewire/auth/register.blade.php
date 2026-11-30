<x-card title="Create an account" subtitle="It only takes a minute.">
    <form wire:submit="register" class="card-body" novalidate>
        <x-input
            name="name"
            label="Name"
            wire:model="name"
            autocomplete="name"
            autofocus
            required
        />

        <x-input
            name="email"
            type="email"
            label="Email"
            wire:model="email"
            autocomplete="email"
            required
        />

        <x-input
            name="password"
            type="password"
            label="Password"
            hint="At least 8 characters."
            wire:model="password"
            autocomplete="new-password"
            required
        />

        <x-input
            name="password_confirmation"
            type="password"
            label="Confirm password"
            wire:model="password_confirmation"
            autocomplete="new-password"
            required
        />

        <x-button full loading="register">Register</x-button>
    </form>

    <x-slot:footer>
        Already have an account? <x-button variant="link" href="{{ route('login') }}">Log in</x-button>
    </x-slot:footer>
</x-card>
