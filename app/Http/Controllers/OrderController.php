<?php

namespace App\Http\Controllers;

use App\Enums\OrderStage;
use App\Enums\Role;
use App\Http\Requests\OrderRequest;
use App\Models\Client;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use App\Services\CapacityPlanner;
use App\Services\MaterialPlanner;
use App\Services\OrderService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function __construct(private OrderService $orders) {}

    private function filtered(Request $request): Builder
    {
        $user = $request->user();
        $q = Order::visibleTo($user)->with(['client', 'salesAgent', 'invoice'])->search($request->string('q')->toString());

        if ($stage = OrderStage::tryFrom((string) $request->query('stage'))) {
            $q->where('stage', $stage->value);
        }
        if ($request->filled('agent')) {
            $q->where('sales_agent_id', $request->integer('agent'));
        }
        if ($request->filled('category')) {
            $q->whereHas('items.product', fn ($p) => $p->where('product_category_id', $request->integer('category')));
        }
        match ($request->query('due')) {
            'week' => $q->open()->whereBetween('due_date', [today(), today()->addDays(7)]),
            'overdue' => $q->open()->whereDate('due_date', '<', today()),
            'month' => $q->open()->whereBetween('due_date', [today(), today()->addDays(30)]),
            default => null,
        };

        $sort = in_array($request->query('sort'), ['number', 'due_date', 'total', 'created_at'], true) ? $request->query('sort') : 'created_at';
        $dir = $request->query('dir') === 'asc' ? 'asc' : 'desc';

        return $q->orderBy($sort, $dir)->orderByDesc('id');
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Order::class);
        $user = $request->user();

        $base = Order::visibleTo($user);
        $counts = (clone $base)->selectRaw('stage, count(*) as n')->groupBy('stage')->pluck('n', 'stage');

        return view('orders.index', [
            'orders' => $this->filtered($request)->paginate(15)->withQueryString(),
            'counts' => $counts,
            'total' => $counts->sum(),
            'agents' => User::withRole(Role::SalesManager)->orderBy('name')->get(),
            'categories' => ProductCategory::orderBy('name')->get(),
            'showFinance' => $user->canAny(['invoices.view', 'orders.create']),
        ]);
    }

    /** CSV of the current filtered list. */
    public function export(Request $request): StreamedResponse
    {
        $this->authorize('viewAny', Order::class);
        $rows = $this->filtered($request)->get();
        $money = $request->user()->canAny(['invoices.view', 'orders.create']);

        return response()->streamDownload(function () use ($rows, $money) {
            $out = fopen('php://output', 'w');
            fputcsv($out, array_merge(['Order', 'Title', 'Client', 'Sales agent', 'Stage', 'Due'], $money ? ['Total', 'Paid'] : []));
            foreach ($rows as $o) {
                fputcsv($out, array_merge(
                    [$o->number, $o->title, $o->client->name, $o->salesAgent->name, $o->stage->label(), $o->due_date->toDateString()],
                    $money ? [$o->total, $o->amountPaid()] : []
                ));
            }
            fclose($out);
        }, 'orders-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv']);
    }

    public function create(Request $request)
    {
        $this->authorize('create', Order::class);

        return view('orders.form', $this->formData($request) + [
            'order' => new Order(['deposit_percent' => 50, 'balance_terms' => 'On delivery', 'due_date' => today()->addWeeks(3)]),
            'items' => old('items', [['product_id' => null, 'qty' => 1]]),
        ]);
    }

    public function store(OrderRequest $request, CapacityPlanner $capacity)
    {
        $items = $request->items();
        $override = $request->boolean('override_capacity') && $request->user()->can('overrideCapacity', Order::class);
        $hours = $this->orders->totals($this->orders->priceItems($items))['bench_hours'];
        $check = $capacity->feasibility($hours, Carbon::parse($request->validated('due_date')));

        if (! $check['feasible'] && ! $override) {
            return back()->withInput()->withErrors([
                'due_date' => 'The workshop cannot fit '.$hours.' bench hours before this date. Earliest safe date: '
                    .($check['earliest']?->format('D j M Y') ?? 'none in the next 6 months').'. Operations can approve an override.',
            ]);
        }

        $order = $this->orders->create($request->orderData(), $items, $request->user(), $override && ! $check['feasible']);

        return redirect()->route('orders.show', $order)->with('status', "Order {$order->number} created. Materials reserved.");
    }

    public function show(Request $request, Order $order)
    {
        $this->authorize('view', $order);
        $order->load(['client', 'salesAgent', 'designer', 'craftsman', 'items.product.category', 'revisions.uploader', 'revisions.reviewer',
            'activities.user', 'workLogs.user', 'reservations.material', 'invoice.payments']);
        $user = $request->user();

        return view('orders.show', [
            'order' => $order,
            'transitions' => app(\App\Policies\OrderPolicy::class)->transitionsFor($user, $order),
            'showFinance' => $user->can('viewFinancials', $order),
            'designers' => User::withRole(Role::Designer)->where('is_active', true)->orderBy('name')->get(),
            'craftsmen' => User::withRole(Role::Craftsman)->where('is_active', true)->orderBy('name')->get(),
            'nextRevision' => $this->nextRevisionLetter($order),
        ]);
    }

    public function edit(Request $request, Order $order)
    {
        $this->authorize('update', $order);
        $order->load('items');

        return view('orders.form', $this->formData($request) + [
            'order' => $order,
            'items' => old('items', $order->items->map(fn ($i) => $i->only(['product_id', 'description', 'details', 'qty', 'unit_price']) + ['bench_hours' => $i->qty ? round($i->bench_hours / $i->qty, 1) : 0])->all()),
        ]);
    }

    public function update(OrderRequest $request, Order $order)
    {
        $this->orders->update($order, $request->orderData(), $request->items(), $request->user());

        return redirect()->route('orders.show', $order)->with('status', 'Order updated.');
    }

    /** Printable job sheet for the workshop (no prices). */
    public function jobSheet(Order $order)
    {
        $this->authorize('view', $order);
        $order->load(['client', 'items', 'craftsman', 'designer', 'revisions']);

        return Pdf::loadView('pdf.job-sheet', ['order' => $order])->download("job-sheet-{$order->number}.pdf");
    }

    private function formData(Request $request): array
    {
        return [
            'clients' => Client::orderBy('name')->get(['id', 'name', 'contact_name', 'address']),
            'products' => Product::with('category')->where('is_active', true)->orderBy('name')->get(),
            'agents' => User::withRole(Role::SalesManager)->where('is_active', true)->orderBy('name')->get(),
            'canPickAgent' => $request->user()->can('orders.view-all'),
            'canOverride' => $request->user()->can('overrideCapacity', Order::class),
        ];
    }

    private function nextRevisionLetter(Order $order): string
    {
        $last = $order->revisions->first()?->revision;

        return $last ? chr(ord($last) + 1) : 'A';
    }
}
