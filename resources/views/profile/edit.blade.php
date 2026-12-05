<x-app-layout title="Profile" :crumbs="['Account', 'Profile']">
    <x-page-head title="Profile" lead="Your contact details and password. Your role is managed by an administrator." />
    <div class="row">
        <div class="col-xl-9">
            <div class="field-section">
                <div class="about"><h3>Details</h3><p>Shown to colleagues on orders and activity.</p></div>
                @include('profile.partials.update-profile-information-form')
            </div>
            <div class="field-section">
                <div class="about"><h3>Password</h3><p>Use a long password you do not use elsewhere.</p></div>
                @include('profile.partials.update-password-form')
            </div>
            <div class="field-section">
                <div class="about"><h3>Access</h3><p>Set by your administrator.</p></div>
                <dl class="dl">
                    <dt>Role</dt><dd>{{ $user->role()?->label() }}</dd>
                    <dt>Permissions</dt><dd>{{ $user->getAllPermissions()->map(fn ($p) => \App\Enums\Permission::tryFrom($p->name)?->label())->filter()->implode(' · ') }}</dd>
                </dl>
            </div>
        </div>
    </div>
</x-app-layout>
