<x-guest-layout>
    <h2>Reset your password</h2>
    <p class="text-muted mb-4">Enter your email and we will send you a link to choose a new password.</p>
    <x-auth-session-status class="mb-3" :status="session('status')" />
    <form method="POST" action="{{ route('password.email') }}">
        @csrf
        <div class="mb-3">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <button class="btn btn-ink w-100">Email reset link</button>
        <a href="{{ route('login') }}" class="d-block text-center small mt-3">Back to sign in</a>
    </form>
</x-guest-layout>
