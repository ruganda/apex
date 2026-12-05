<?php

namespace App\View\Components;

use App\Enums\Permission as P;
use App\Models\Invoice;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;
use Illuminate\View\View;

class AppLayout extends Component
{
    /** @param array<int, string|array{0:string,1:string}> $crumbs */
    public function __construct(public string $title = '', public array $crumbs = []) {}

    /**
     * Sidebar, filtered by permission. Each link: [label, icon, route, permission(s) any-of, active pattern, count?]
     */
    public function nav(): array
    {
        $u = Auth::user();
        $any = fn (P ...$p) => $u->canAny(array_map(fn ($x) => $x->value, $p));

        $groups = [
            'Overview' => [
                ['Dashboard', 'fa-regular fa-chart-bar', 'dashboard', $any(P::DashboardView), 'dashboard'],
            ],
            'Operations' => [
                ['Orders', 'fa-regular fa-folder-open', 'orders.index', $any(P::OrdersViewAll, P::OrdersViewOwn), 'orders.*',
                    fn () => Order::visibleTo($u)->open()->count()],
                [$u->can(P::OrdersViewAll->value) ? 'Workshop' : 'My bench', 'fa-solid fa-hammer', 'workshop.index', $any(P::ProductionUpdateStage), 'workshop.*',
                    fn () => $u->can(P::OrdersViewAll->value) ? null : Order::open()->where(fn ($q) => $q->where('craftsman_id', $u->id)->orWhere('designer_id', $u->id))->count()],
                ['Schedule', 'fa-regular fa-calendar', 'schedule.index', $any(P::ProductionAllocate, P::ProductionUpdateStage), 'schedule.*'],
                ['Order specs', 'fa-regular fa-folder-open', 'orders.index', ! $any(P::OrdersViewAll, P::OrdersViewOwn) && $any(P::OrdersViewAssigned), 'orders.*'],
                ['Materials', 'fa-solid fa-layer-group', 'materials.index', $any(P::MaterialsView), 'materials.*'],
            ],
            'Finance' => [
                ['Invoices', 'fa-regular fa-file-lines', 'invoices.index', $any(P::InvoicesView), 'invoices.*',
                    fn () => Invoice::visibleTo($u)->outstanding()->count()],
                ['Reports', 'fa-regular fa-chart-bar', 'reports.index', $any(P::ReportsView), 'reports.*'],
            ],
            'Directory' => [
                ['Clients', 'fa-regular fa-building', 'clients.index', $any(P::ClientsView), 'clients.*'],
                ['Product lines', 'fa-solid fa-chair', 'catalogue.index', $any(P::CatalogueManage), 'catalogue.*|products.*'],
                ['People & roles', 'fa-regular fa-user', 'people.index', $any(P::UsersManage), 'people.*'],
            ],
        ];

        return collect($groups)
            ->map(fn ($links) => collect($links)->filter(fn ($l) => $l[3])->map(fn ($l) => [
                'label' => $l[0], 'icon' => $l[1], 'url' => route($l[2]),
                'active' => request()->routeIs(...explode('|', $l[4])),
                'count' => isset($l[5]) ? ($l[5])() : null,
            ])->values())
            ->filter(fn ($links) => $links->isNotEmpty())
            ->all();
    }

    /**
     * Command palette (⌘K) entries this user may use. Each: group, label, icon, and a url or a client-side action.
     *
     * @param  array<string, \Illuminate\Support\Collection>  $nav
     */
    protected function commands(array $nav): array
    {
        $u = Auth::user();
        $can = fn (P $p) => $u->can($p->value);

        $create = array_values(array_filter([
            $u->can('create', Order::class) ? ['New order', 'fa-solid fa-plus', route('orders.create'), 'create order quote'] : null,
            $can(P::PaymentsRecord) ? ['Record a payment', 'fa-solid fa-money-bill-wave', route('invoices.index', ['pay' => 1]), 'receipt cash bank mobile money'] : null,
            $can(P::ClientsManage) ? ['New client', 'fa-regular fa-building', route('clients.create'), 'add customer company'] : null,
            $can(P::CatalogueManage) ? ['New product', 'fa-solid fa-chair', route('products.create'), 'catalogue item'] : null,
            $can(P::UsersManage) ? ['Add a person', 'fa-regular fa-user', route('people.create'), 'staff user invite'] : null,
            $can(P::OrdersViewAll) || $can(P::OrdersViewOwn) ? ['Export orders (Excel)', 'fa-solid fa-file-excel', route('orders.export'), 'download spreadsheet csv'] : null,
        ]));

        $go = collect($nav)->flatten(1)->map(fn ($l) => ['Go to '.$l['label'], $l['icon'], $l['url'], ''])->values()->all();

        $rows = collect()
            ->concat(array_map(fn ($c) => ['Create', ...$c], $create))
            ->concat(array_map(fn ($c) => ['Navigate', ...$c], $go))
            ->push(['Preferences', 'Switch light / dark theme', 'fa-solid fa-circle-half-stroke', '#theme', 'dark light mode appearance'])
            ->push(['Preferences', 'Change accent color', 'fa-solid fa-palette', '#accent', 'theme colour brand green walnut brass'])
            ->push(['Preferences', 'Profile & password', 'fa-regular fa-id-badge', route('profile.edit'), 'account settings'])
            ->push(['Preferences', 'Sign out', 'fa-solid fa-arrow-right-from-bracket', '#logout', 'log out exit']);

        return $rows->map(fn ($r) => ['group' => $r[0], 'label' => $r[1], 'icon' => $r[2], 'url' => $r[3], 'keywords' => $r[4]])->all();
    }

    public function render(): View
    {
        $nav = $this->nav();

        return view('layouts.app', ['nav' => $nav, 'commands' => $this->commands($nav)]);
    }
}
