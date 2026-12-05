<?php

namespace App\Http\Controllers;

use App\Enums\Permission;
use App\Enums\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', User::class);
        $role = Role::tryFrom((string) $request->query('role'));
        $term = $request->string('q')->trim()->toString();

        $users = User::staff()->with('roles')
            ->when($role, fn ($q) => $q->role($role->value))
            ->when($term, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
            ->withCount([
                'bookedOrders as booked_open' => fn ($q) => $q->open(),
                'craftOrders as craft_open' => fn ($q) => $q->open(),
                'designOrders as design_open' => fn ($q) => $q->open(),
            ])
            ->orderByDesc('is_active')->orderBy('name')
            ->paginate(15)->withQueryString();

        $counts = collect(Role::staff())->mapWithKeys(fn (Role $r) => [$r->value => User::staff()->role($r->value)->count()]);

        return view('people.index', ['users' => $users, 'counts' => $counts, 'role' => $role]);
    }

    /** Read-only RBAC matrix generated from the live permission data. */
    public function roles()
    {
        $this->authorize('viewAny', User::class);
        $roles = \Spatie\Permission\Models\Role::with('permissions')->get()->keyBy('name');

        return view('people.roles', [
            'roles' => Role::cases(),
            'granted' => $roles->map(fn ($r) => $r->permissions->pluck('name')->all()),
            'groups' => collect(Permission::cases())->groupBy(fn (Permission $p) => $p->group()),
        ]);
    }

    public function create()
    {
        $this->authorize('create', User::class);

        return view('people.form', ['user' => new User(['weekly_capacity_hours' => 42, 'is_active' => true]), 'roles' => Role::staff()]);
    }

    public function store(Request $request)
    {
        $this->authorize('create', User::class);
        $data = $this->validated($request);
        $user = User::create(collect($data)->except('role')->all() + ['password' => Str::password(32)]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->syncRoles([$data['role']]);
        Password::sendResetLink(['email' => $user->email]);

        return redirect()->route('people.index')->with('status', "{$user->name} invited. They will receive an email to set a password.");
    }

    public function edit(User $user)
    {
        $this->authorize('update', $user);
        abort_if($user->isClient(), 404);

        return view('people.form', ['user' => $user, 'roles' => Role::staff()]);
    }

    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);
        abort_if($user->isClient(), 404);
        $data = $this->validated($request, $user);

        if ($request->user()->cannot('changeRoleOrStatus', $user)) {
            // You can edit your own details but not your own role or active status.
            unset($data['role'], $data['is_active']);
        }

        $user->update(collect($data)->except('role')->all());
        if (isset($data['role'])) {
            $user->syncRoles([$data['role']]);
        }

        return redirect()->route('people.index')->with('status', "{$user->name} updated.");
    }

    public function toggleStatus(Request $request, User $user)
    {
        $this->authorize('changeRoleOrStatus', $user);
        abort_if($user->isClient(), 404);
        $user->update(['is_active' => ! $user->is_active]);

        return back()->with('status', $user->name.($user->is_active ? ' reactivated.' : ' deactivated.'));
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', Rule::unique('users', 'email')->ignore($user)],
            'phone' => ['nullable', 'string', 'max:40'],
            'job_title' => ['nullable', 'string', 'max:80'],
            'team' => ['nullable', 'string', 'max:80'],
            'role' => ['required', new Enum(Role::class), Rule::notIn([Role::Client->value])],
            'weekly_capacity_hours' => ['required', 'integer', 'between:0,80'],
            'is_active' => ['boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
