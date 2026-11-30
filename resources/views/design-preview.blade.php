{{--
    Component showcase: the theme and every shared component.
    Served at `/design` outside production only (see routes/web.php).
--}}
<x-layouts::app title="Design preview" align="top">
    <x-card title="Design preview" subtitle="White theme with yellow actions and black content." size="profile">
        <x-alert type="success">Success alert — e.g. “You have been logged out.”</x-alert>
        <x-alert type="error">Error alert — e.g. “These credentials do not match our records.”</x-alert>

        <x-input name="preview_name" label="Name" placeholder="Jane Doe" autocomplete="off" />
        <x-input name="preview_email" type="email" label="Email" value="not-an-email" error="Please enter a valid email address." />
        <x-input name="preview_password" type="password" label="Password" hint="At least 8 characters." />

        <label class="checkbox">
            <input type="checkbox" name="preview_remember">
            Remember me
        </label>

        <x-button type="button" full>Primary button</x-button>
        <x-button type="button" variant="secondary" full>Secondary button</x-button>
        <x-button type="button" full disabled>Disabled button</x-button>

        <x-slot:footer>
            Link style: <x-button variant="link" href="{{ route('register') }}">Create an account</x-button>
        </x-slot:footer>
    </x-card>
</x-layouts::app>
