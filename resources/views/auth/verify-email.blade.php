<x-guest-layout>
    <h2>Verify your email</h2>
    <p class="text-muted mb-4">We sent a verification link to your email. Click it to activate your account.</p>
    @if (session('status') == 'verification-link-sent')
        <div class="callout ok mb-3">A new verification link has been sent.</div>
    @endif
    <div class="d-flex gap-2">
        <form method="POST" action="{{ route('verification.send') }}">@csrf<button class="btn btn-ink">Resend link</button></form>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-ghost">Sign out</button></form>
    </div>
</x-guest-layout>
