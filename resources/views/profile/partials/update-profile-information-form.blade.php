<form method="post" action="{{ route('profile.update') }}" class="row g-3">
    @csrf @method('patch')
    <div class="col-md-6">
        <x-input-label for="name" value="Name" />
        <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autocomplete="name" />
        <x-input-error :messages="$errors->get('name')" />
    </div>
    <div class="col-md-6">
        <x-input-label for="email" value="Email" />
        <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
        <x-input-error :messages="$errors->get('email')" />
        @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
            <div class="form-text">Your email is unverified.</div>
        @endif
    </div>
    <div class="col-12 d-flex align-items-center gap-3">
        <button class="btn btn-primary">Save</button>
        @if (session('status') === 'profile-updated')<span class="small text-muted">Saved.</span>@endif
    </div>
</form>
