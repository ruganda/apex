<x-guest-layout>
    <form method="POST" action="{{ route('login') }}">
        @csrf
        <h2>Sign in</h2>
        <p class="text-muted mb-4">Use the email your administrator set up for you.</p>
        <x-auth-session-status class="mb-3" :status="session('status')" />

        <div class="mb-3">
            <x-input-label for="email" value="Email" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" />
        </div>
        <div class="mb-2">
            <div class="d-flex"><x-input-label for="password" value="Password" />
                @if (Route::has('password.request'))<a href="{{ route('password.request') }}" class="ms-auto small-2">Forgot password?</a>@endif
            </div>
            <x-text-input id="password" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" />
        </div>
        <div class="form-check my-3">
            <input class="form-check-input" type="checkbox" id="remember_me" name="remember">
            <label class="form-check-label small" for="remember_me">Keep me signed in on this device</label>
        </div>
        <button class="btn btn-ink w-100">Sign in</button>

        <div class="divider">Clients</div>
        <p class="small text-muted mb-0">Clients sign in here too, with the email your account manager registered. You will land in your client portal.</p>
        <p class="text-muted small-2 mt-5 mb-0">Access is limited to your role. Activity is logged.</p>
    </form>

    @if ($demoUsers->isNotEmpty())
        <div class="divider">Demo users</div>
        <p class="small text-muted mb-2">For demoing this project. Password for every account below is <b class="mono">password</b>.</p>
        <ul class="list-unstyled small mb-0">
            @foreach ($demoUsers as $demo)
                <li class="d-flex justify-content-between py-1">
                    <span class="text-muted">{{ $demo['role'] }}</span>
                    <span class="mono">{{ $demo['email'] }}</span>
                </li>
            @endforeach
        </ul>
    @endif
</x-guest-layout>
