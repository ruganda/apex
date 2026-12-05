<form method="post" action="{{ route('password.update') }}" class="row g-3">
    @csrf @method('put')
    <div class="col-md-4">
        <x-input-label for="update_password_current_password" value="Current password" />
        <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
        <x-input-error :messages="$errors->updatePassword->get('current_password')" />
    </div>
    <div class="col-md-4">
        <x-input-label for="update_password_password" value="New password" />
        <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password')" />
    </div>
    <div class="col-md-4">
        <x-input-label for="update_password_password_confirmation" value="Confirm" />
        <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
        <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
    </div>
    <div class="col-12 d-flex align-items-center gap-3">
        <button class="btn btn-primary">Update password</button>
        @if (session('status') === 'password-updated')<span class="small text-muted">Saved.</span>@endif
    </div>
</form>
