{{--
    <x-button>Save</x-button>                                   primary submit button
    <x-button variant="secondary" type="button">Cancel</x-button>
    <x-button variant="link" href="/register">Create account</x-button>   renders an <a>
    <x-button full loading="register">Register</x-button>       full width + "Please wait…" while the Livewire `register` action runs
--}}
@props([
    'variant' => 'primary', // primary | secondary | link
    'type' => 'submit',
    'href' => null,
    'full' => false,
    'loading' => null,      // Livewire action name to target with wire:loading
])

@php
    $classes = ['btn', 'btn-'.$variant, 'btn-full' => $full];
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button
        type="{{ $type }}"
        {{ $attributes->class($classes) }}
        @if ($loading) wire:loading.attr="disabled" wire:target="{{ $loading }}" @endif
    >
        @if ($loading)
            <span wire:loading.remove wire:target="{{ $loading }}">{{ $slot }}</span>
            <span wire:loading wire:target="{{ $loading }}">Please wait…</span>
        @else
            {{ $slot }}
        @endif
    </button>
@endif
