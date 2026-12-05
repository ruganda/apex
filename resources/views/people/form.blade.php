@php $self = $user->exists && $user->is(auth()->user()); @endphp
<x-app-layout :title="$user->exists ? $user->name : 'Invite person'" :crumbs="[['People & roles', route('people.index')], $user->exists ? $user->name : 'Invite']">
    <form method="post" action="{{ $user->exists ? route('people.update', $user) : route('people.store') }}">
        @csrf @if ($user->exists) @method('put') @endif
        <x-page-head :title="$user->exists ? $user->name : 'Invite person'" :lead="$user->exists ? null : 'They receive an email with a link to set their own password.'">
            <x-slot:actions><a href="{{ route('people.index') }}" class="btn btn-ghost">Cancel</a><button class="btn btn-primary">{{ $user->exists ? 'Save' : 'Send invitation' }}</button></x-slot:actions>
        </x-page-head>
        <div class="row"><div class="col-xl-9">
            <div class="field-section">
                <div class="about"><h3>Details</h3></div>
                <div class="row g-3">
                    <div class="col-md-6"><x-input-label for="name" value="Name" /><x-text-input id="name" name="name" :value="old('name', $user->name)" required /><x-input-error :messages="$errors->get('name')" /></div>
                    <div class="col-md-6"><x-input-label for="email" value="Work email" /><x-text-input id="email" type="email" name="email" :value="old('email', $user->email)" required /><x-input-error :messages="$errors->get('email')" /></div>
                    <div class="col-md-4"><x-input-label for="phone" value="Phone" /><x-text-input id="phone" name="phone" :value="old('phone', $user->phone)" /></div>
                    <div class="col-md-4"><x-input-label for="job" value="Job title" /><x-text-input id="job" name="job_title" :value="old('job_title', $user->job_title)" /></div>
                    <div class="col-md-4"><x-input-label for="team" value="Bench / team" /><x-text-input id="team" name="team" :value="old('team', $user->team)" placeholder="e.g. Bench 3 · Joinery" /></div>
                </div>
            </div>
            <div class="field-section">
                <div class="about"><h3>Role &amp; access</h3><p>Each person has one role. See <a href="{{ route('people.roles') }}">role permissions</a>.</p></div>
                <div>
                    @if ($self)<div class="callout mb-3 small">You cannot change your own role or deactivate yourself. Ask another administrator.</div>@endif
                    <div class="row g-2 mb-3">
                        @foreach ($roles as $r)
                            <div class="col-md-4">
                                <input type="radio" class="btn-check" name="role" id="role-{{ $r->value }}" value="{{ $r->value }}" @checked(old('role', $user->role()?->value ?? 'sales_manager') === $r->value) @disabled($self && $user->role() !== $r)>
                                <label class="btn btn-line w-100 text-start" for="role-{{ $r->value }}">{{ $r->label() }}</label>
                            </div>
                        @endforeach
                        @if ($self)<input type="hidden" name="role" value="{{ $user->role()?->value }}">@endif
                    </div>
                    <x-input-error :messages="$errors->get('role')" />
                    <div class="row g-3">
                        <div class="col-md-4"><x-input-label for="cap" value="Bench hours per week" /><x-text-input id="cap" name="weekly_capacity_hours" class="num" :value="old('weekly_capacity_hours', $user->weekly_capacity_hours)" /><div class="form-text">Used for craftsman capacity.</div></div>
                        <div class="col-md-8 d-flex align-items-center">
                            <div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="active" @checked(old('is_active', $user->is_active)) @disabled($self)>
                                <label class="form-check-label" for="active">Account active — deactivated people are signed out and cannot sign in</label></div>
                            @if ($self)<input type="hidden" name="is_active" value="1">@endif
                        </div>
                    </div>
                </div>
            </div>
        </div></div>
    </form>
</x-app-layout>
