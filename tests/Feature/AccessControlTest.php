<?php

use App\Enums\InvoiceStatus;
use App\Enums\OrderStage;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

beforeEach(function () {
    $this->seed(DatabaseSeeder::class);
    $this->user = fn (string $email) => User::where('email', $email)->firstOrFail();
});

function as_(string $email)
{
    return test()->actingAs(User::where('email', $email)->firstOrFail());
}

/* --------------------------------------------------------------- sign-in */

it('sends each role to its own start page after login', function (string $email, string $route) {
    $this->post('/login', ['email' => $email, 'password' => 'password'])->assertRedirect(route($route));
})->with([
    'admin' => ['admin@apex.test', 'dashboard'],
    'sales' => ['sales@apex.test', 'dashboard'],
    'accountant' => ['accounts@apex.test', 'dashboard'],
    'designer' => ['designer@apex.test', 'workshop.index'],
    'craftsman' => ['craftsman@apex.test', 'workshop.index'],
    'client' => ['client@apex.test', 'portal.home'],
]);

it('refuses a deactivated account', function () {
    User::where('email', 'sales@apex.test')->update(['is_active' => false]);

    $this->post('/login', ['email' => 'sales@apex.test', 'password' => 'password']);
    $this->assertGuest();
});

it('has no public registration', function () {
    $this->get('/register')->assertNotFound();
});

/* ---------------------------------------------------------------- staff pages */

it('renders every staff page for the admin', function () {
    $order = Order::open()->first();
    $invoice = Invoice::first();
    as_('admin@apex.test');

    foreach (['dashboard', 'orders.index', 'orders.create', 'workshop.index', 'schedule.index', 'materials.index', 'invoices.index', 'reports.index', 'clients.index', 'catalogue.index', 'people.index', 'people.roles', 'people.create', 'profile.edit'] as $r) {
        $this->get(route($r))->assertOk();
    }
    $this->get(route('orders.show', $order))->assertOk();
    $this->get(route('orders.edit', $order))->assertOk();
    $this->get(route('invoices.show', $invoice))->assertOk();
    $this->get(route('clients.show', $order->client))->assertOk();
});

it('keeps people management to admins', function (string $email) {
    as_($email)->get(route('people.index'))->assertForbidden();
})->with(['sales@apex.test', 'accounts@apex.test', 'designer@apex.test']);

it('keeps the dashboard and reports away from the workshop', function () {
    as_('craftsman@apex.test');
    $this->get(route('dashboard'))->assertForbidden();
    $this->get(route('reports.index'))->assertForbidden();
    $this->get(route('workshop.index'))->assertOk();
});

/* ---------------------------------------------------------------- record level */

it('shows a craftsman only the orders assigned to them', function () {
    $me = ($this->user)('craftsman@apex.test');
    $mine = Order::where('craftsman_id', $me->id)->first();
    $other = Order::where('craftsman_id', '!=', $me->id)->orWhereNull('craftsman_id')->first();

    as_('craftsman@apex.test');
    $this->get(route('orders.show', $mine))->assertOk();
    $this->get(route('orders.show', $other))->assertForbidden();
    $this->get(route('orders.index'))->assertOk()->assertDontSee($other->number);
});

it('shows a sales manager only their own orders', function () {
    $me = ($this->user)('sales@apex.test');
    $other = Order::where('sales_agent_id', '!=', $me->id)->first();

    as_('sales@apex.test')->get(route('orders.show', $other))->assertForbidden();
});

it('lets a craftsman move their job only along the workshop path', function () {
    $me = ($this->user)('craftsman@apex.test');
    $order = Order::where('craftsman_id', $me->id)->where('stage', OrderStage::InProduction)->firstOrFail();

    as_('craftsman@apex.test');
    $this->patchJson(route('orders.stage', $order), ['stage' => 'delivered'])->assertForbidden();
    $this->patchJson(route('orders.stage', $order), ['stage' => 'quality_check'])
        ->assertOk()->assertJson(['stage' => 'quality_check']);
    expect($order->fresh()->stage)->toBe(OrderStage::QualityCheck);
});

/* ---------------------------------------------------------------- client portal */

it('keeps clients inside the portal and away from other clients', function () {
    $client = ($this->user)('client@apex.test');
    $own = Order::where('client_id', $client->client_id)->firstOrFail();
    $foreign = Order::where('client_id', '!=', $client->client_id)->firstOrFail();
    $foreignInvoice = Invoice::where('client_id', '!=', $client->client_id)->firstOrFail();
    $ownInvoice = Invoice::where('client_id', $client->client_id)->firstOrFail();

    as_('client@apex.test');
    $this->get(route('dashboard'))->assertRedirect(route('portal.home'));
    $this->get(route('orders.index'))->assertRedirect(route('portal.home'));
    $this->get(route('portal.home'))->assertOk()->assertSee($own->number);
    $this->get(route('portal.orders.show', $own))->assertOk();
    $this->get(route('portal.orders.show', $foreign))->assertForbidden();
    $this->get(route('invoices.pdf', $ownInvoice))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('invoices.pdf', $foreignInvoice))->assertForbidden();
});

it('keeps staff out of the portal', function () {
    as_('admin@apex.test')->get(route('portal.home'))->assertForbidden();
});

/* ---------------------------------------------------------------- finance */

it('lets an accountant record a partial payment', function () {
    $invoice = Invoice::where('status', InvoiceStatus::Unpaid)->firstOrFail();
    $part = intdiv($invoice->total, 3);

    as_('accounts@apex.test')->post(route('payments.store', $invoice), [
        'amount' => number_format($part), 'method' => 'bank_transfer', 'reference' => 'TT-001', 'paid_at' => today()->toDateString(),
    ])->assertRedirect()->assertSessionHasNoErrors();

    $invoice->refresh();
    expect($invoice->amount_paid)->toBe($part)
        ->and($invoice->status)->toBe(InvoiceStatus::Partial);
});

it('refuses overpayment', function () {
    $invoice = Invoice::where('status', InvoiceStatus::Unpaid)->firstOrFail();

    as_('accounts@apex.test')->post(route('payments.store', $invoice), [
        'amount' => $invoice->total + 1, 'method' => 'cash', 'paid_at' => today()->toDateString(),
    ])->assertSessionHasErrors('amount');
});

it('separates duties: admin and sales cannot record payments', function (string $email) {
    $invoice = Invoice::where('status', InvoiceStatus::Unpaid)->firstOrFail();

    as_($email)->post(route('payments.store', $invoice), [
        'amount' => 1000, 'method' => 'cash', 'paid_at' => today()->toDateString(),
    ])->assertForbidden();
})->with(['admin@apex.test', 'sales@apex.test']);

/* ---------------------------------------------------------------- AJAX */

it('answers the feasibility check with materials, capacity and a verdict', function () {
    $product = Product::has('materials')->firstOrFail();

    as_('sales@apex.test')->postJson(route('ajax.feasibility'), [
        'items' => [['product_id' => $product->id, 'qty' => 4]],
        'due_date' => today()->addWeeks(6)->toDateString(),
    ])->assertOk()->assertJsonStructure([
        'materials' => [['name', 'unit', 'needed', 'free', 'state']],
        'capacity' => ['needed', 'committed', 'available', 'utilisation', 'earliest'],
        'verdict' => ['level', 'text'],
    ]);
});

it('serves instant search and workload as JSON', function () {
    $order = Order::first();
    as_('admin@apex.test');

    $this->getJson(route('ajax.search', ['q' => $order->number]))->assertOk()->assertJsonPath('results.0.label', fn ($l) => str_contains($l, $order->number));
    $this->getJson(route('ajax.workload'))->assertOk()->assertJsonStructure(['updated_at', 'craftsmen' => [['name', 'hours', 'capacity', 'percent']]]);
});

it('does not leak other people\'s orders through search', function () {
    $me = ($this->user)('craftsman@apex.test');
    $other = Order::where('craftsman_id', '!=', $me->id)->firstOrFail();

    $labels = collect(as_('craftsman@apex.test')->getJson(route('ajax.search', ['q' => $other->number]))->json('results'))->pluck('label');
    expect($labels->filter(fn ($l) => str_contains($l, $other->number)))->toBeEmpty();
});

/* ---------------------------------------------------------------- reports */

it('exports every report in PDF, Excel and CSV', function (string $format, string $type) {
    as_('admin@apex.test');
    foreach (['daily-sales', 'production-pipeline', 'unpaid-invoices'] as $key) {
        $res = $this->get(route('reports.export', [$key, $format]));
        $res->assertOk();
        expect($res->headers->get('content-type'))->toContain($type)
            ->and($res->headers->get('content-disposition'))->toContain('attachment');
    }
})->with([
    'pdf' => ['pdf', 'application/pdf'],
    'xlsx' => ['xlsx', 'spreadsheetml'],
    'csv' => ['csv', 'text/csv'],
]);

it('hides finance reports from sales', function () {
    as_('sales@apex.test')->get(route('reports.export', ['payments-received', 'csv']))->assertForbidden();
});
