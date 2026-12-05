<x-app-layout title="People & roles" :crumbs="['Directory', 'People & roles']">
    <x-page-head title="People & roles" lead="Staff accounts and what each role can do. Client logins are managed from each client's page.">
        <x-slot:actions><a href="{{ route('people.create') }}" class="btn btn-primary"><i class="fa-solid fa-user-plus me-2"></i>Invite person</a></x-slot:actions>
    </x-page-head>
    <nav class="tabs reveal d1"><a href="{{ route('people.index') }}" class="active">People <span class="n">{{ $counts->sum() }}</span></a><a href="{{ route('people.roles') }}">Role permissions</a></nav>
    <section class="panel reveal d2">
        <form class="filterbar" method="get" data-autosubmit>
            @if(request('role'))<input type="hidden" name="role" value="{{ request('role') }}">@endif
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Name or email" aria-label="Search people"></div>
            <a class="chip {{ $role ? '' : 'on' }}" href="{{ route('people.index', ['q' => request('q')]) }}">All <span class="n">{{ $counts->sum() }}</span></a>
            @foreach (App\Enums\Role::staff() as $r)
                <a class="chip {{ $role === $r ? 'on' : '' }}" href="{{ route('people.index', ['role' => $r->value, 'q' => request('q')]) }}">{{ \Illuminate\Support\Str::plural($r->label()) }} <span class="n">{{ $counts[$r->value] }}</span></a>
            @endforeach
        </form>
        <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Name</th><th>Role</th><th>Bench / team</th><th class="t-right">Open jobs</th><th>Last active</th><th></th></tr></thead>
            <tbody>
            @foreach ($users as $p)
                <tr class="{{ $p->is_active ? '' : 'text-muted' }}">
                    <td><div class="d-flex align-items-center gap-2"><span class="avatar" @unless($p->is_active) style="opacity:.5" @endunless>{{ $p->initials() }}</span><div><div class="fw-medium">{{ $p->name }}</div><div class="text-muted small-2">{{ $p->email }}</div></div></div></td>
                    <td><span class="tag {{ $p->role() === App\Enums\Role::Admin ? 'solid' : '' }}">{{ $p->role()?->label() ?? 'No role' }}</span> @unless($p->is_active)<span class="tag">deactivated</span>@endunless</td>
                    <td>{{ $p->team ?? '—' }}</td>
                    <td class="t-right num">{{ ($p->booked_open + $p->craft_open + $p->design_open) ?: '—' }}</td>
                    <td class="text-muted small">{{ $p->last_seen_at?->diffForHumans() ?? 'Never' }}</td>
                    <td class="t-right">
                        <div class="d-inline-flex gap-1">
                        <a href="{{ route('people.edit', $p) }}" class="btn btn-ghost btn-sm" aria-label="Edit {{ $p->name }}"><i class="fa-regular fa-pen-to-square"></i></a>
                        @can('changeRoleOrStatus', $p)
                            <form method="post" action="{{ route('people.status', $p) }}" onsubmit="return confirm('{{ $p->is_active ? 'Deactivate' : 'Reactivate' }} {{ $p->name }}?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-ghost btn-sm" aria-label="{{ $p->is_active ? 'Deactivate' : 'Reactivate' }} {{ $p->name }}" title="{{ $p->is_active ? 'Deactivate' : 'Reactivate' }}">
                                    <i class="fa-solid {{ $p->is_active ? 'fa-user-slash' : 'fa-user-check' }}"></i>
                                </button>
                            </form>
                        @endcan
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
        </div>
        <x-pager :paginator="$users" noun="people" />
    </section>
</x-app-layout>
