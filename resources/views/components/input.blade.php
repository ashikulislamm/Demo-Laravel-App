{{--
    <x-input name="email" type="email" label="Email" wire:model="email" autocomplete="email" />

    Shows the first validation error for `name` automatically (or pass `error="..."` to force one).
    Any extra attributes (wire:model, placeholder, required, autocomplete …) go on the <input>.

    Password fields (type="password") get a Show/Hide toggle automatically (Alpine.js, bundled with Livewire).
    Pass :toggle="false" to turn it off.
--}}
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'id' => null,
    'hint' => null,
    'error' => null,
    'toggle' => true,
])

@php
    $id = $id ?? $name;
    $message = $error ?? (isset($errors) ? $errors->first($name) : null);
    $describedBy = $message ? $id.'-error' : ($hint ? $id.'-hint' : null);
    $hasToggle = $type === 'password' && $toggle;
@endphp

<div class="field" @if ($hasToggle) x-data="{ show: false }" @endif>
    @if ($label)
        <label for="{{ $id }}" class="field-label">{{ $label }}</label>
    @endif

    @if ($hasToggle)
        <div class="input-wrap">
    @endif

    <input
        id="{{ $id }}"
        name="{{ $name }}"
        type="{{ $type }}"
        {{ $attributes->class(['input', 'input-error' => $message, 'input-has-toggle' => $hasToggle]) }}
        @if ($hasToggle) x-bind:type="show ? 'text' : 'password'" @endif
        @if ($message) aria-invalid="true" @endif
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
    >

    @if ($hasToggle)
            <button
                type="button"
                class="input-toggle"
                aria-controls="{{ $id }}"
                aria-label="Show password"
                aria-pressed="false"
                x-on:click="show = ! show"
                x-bind:aria-label="show ? 'Hide password' : 'Show password'"
                x-bind:aria-pressed="show.toString()"
                x-cloak
            >
                {{-- Eye: password hidden → click to show --}}
                <svg x-show="! show" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z" />
                    <circle cx="12" cy="12" r="3" />
                </svg>
                {{-- Eye off: password visible → click to hide --}}
                <svg x-show="show" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M10.6 5.1A10.6 10.6 0 0 1 12 5c6.5 0 10 7 10 7a17.6 17.6 0 0 1-2.2 3.2" />
                    <path d="M6.6 6.6C3.9 8.4 2 12 2 12s3.5 7 10 7a9.7 9.7 0 0 0 5.4-1.6" />
                    <path d="M9.9 9.9a3 3 0 0 0 4.2 4.2" />
                    <path d="m2 2 20 20" />
                </svg>
            </button>
        </div>
    @endif

    @if ($message)
        <p id="{{ $id }}-error" class="field-error">{{ $message }}</p>
    @elseif ($hint)
        <p id="{{ $id }}-hint" class="field-hint">{{ $hint }}</p>
    @endif
</div>
