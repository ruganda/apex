<x-guest-layout>
    <h2>Confirm your password</h2>
    <p class="text-muted mb-4">This is a protected area. Please confirm your password to continue.</p>
    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf
        <div class="mb-4">
            <x-input-label for="password" value="Password" />
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <button class="btn btn-ink w-100">Confirm</button>
    </form>
</x-guest-layout>
