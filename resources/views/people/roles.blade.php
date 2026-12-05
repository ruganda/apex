<x-app-layout title="Role permissions" :crumbs="['Directory', ['People & roles', route('people.index')], 'Role permissions']">
    <x-page-head title="People & roles" lead="What each role can do. Record-level rules (own orders, assigned jobs, own client account) are enforced on top of these permissions." />
    <nav class="tabs reveal d1"><a href="{{ route('people.index') }}">People</a><a href="{{ route('people.roles') }}" class="active">Role permissions</a></nav>
    <section class="panel reveal d2">
        <div class="table-responsive">
        <table class="table matrix">
            <thead><tr><th>Capability</th>@foreach ($roles as $r)<th>{{ $r->label() }}</th>@endforeach</tr></thead>
            <tbody>
            @foreach ($groups as $group => $perms)
                <tr class="grp"><td colspan="{{ count($roles) + 1 }}">{{ $group }}</td></tr>
                @foreach ($perms as $p)
                    <tr><td>{{ $p->label() }}<div class="small-2 text-muted mono">{{ $p->value }}</div></td>
                        @foreach ($roles as $r)
                            <td>@if (in_array($p->value, $granted[$r->value] ?? [], true))<i class="fa-solid fa-check y" aria-label="Yes"></i>@else<span class="n" aria-label="No">—</span>@endif</td>
                        @endforeach</tr>
                @endforeach
            @endforeach
            </tbody>
        </table>
        </div>
        <div class="panel-foot small text-muted">Defined in <span class="mono">app/Enums/Permission.php</span>. Change the matrix there and run <span class="mono">php artisan db:seed --class=RolesAndPermissionsSeeder</span>.</div>
    </section>
</x-app-layout>
