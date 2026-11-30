{{--
    <x-alert type="success">Profile saved.</x-alert>
    <x-alert type="error">These credentials do not match our records.</x-alert>
--}}
@props([
    'type' => 'success', // success | error
])

<div
    role="{{ $type === 'error' ? 'alert' : 'status' }}"
    {{ $attributes->class(['alert', 'alert-'.$type]) }}
>
    {{ $slot }}
</div>
