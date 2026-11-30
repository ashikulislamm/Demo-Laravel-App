<x-card size="profile">
    <div class="profile-header">
        <div class="avatar" aria-hidden="true">{{ $this->initial }}</div>
        <h1 class="h2">{{ $this->user->name }}</h1>
        <p class="text-muted">{{ $this->user->email }}</p>
    </div>

    <dl class="details">
        <div class="details-row">
            <dt>Name</dt>
            <dd>{{ $this->user->name }}</dd>
        </div>
        <div class="details-row">
            <dt>Email</dt>
            <dd>{{ $this->user->email }}</dd>
        </div>
        <div class="details-row">
            <dt>Joined</dt>
            <dd>
                <time datetime="{{ $this->user->created_at?->toIso8601String() }}">{{ $this->joined }}</time>
            </dd>
        </div>
    </dl>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <x-button variant="secondary" full>Logout</x-button>
    </form>
</x-card>
