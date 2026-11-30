{{--
    <x-card title="Welcome back" subtitle="Log in to continue"> ... </x-card>

    size: auth (420px, default) | profile (560px) | wide (1100px)
    Use the `footer` slot for links under the card body.
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'size' => 'auth',
])

<section {{ $attributes->class(['card', 'card-'.$size]) }}>
    @if ($title || $subtitle)
        <header class="card-header">
            @if ($title)
                <h1 class="h2">{{ $title }}</h1>
            @endif
            @if ($subtitle)
                <p class="card-subtitle">{{ $subtitle }}</p>
            @endif
        </header>
    @endif

    <div class="card-body">
        {{ $slot }}
    </div>

    @isset($footer)
        <footer class="card-footer">
            {{ $footer }}
        </footer>
    @endisset
</section>
