<?php

namespace App\Http\Controllers;

use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Order;
use App\Services\OrderService;
use App\Support\Sequence;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $this->authorize('viewAny', Invoice::class);
        $user = $request->user();
        $base = Invoice::visibleTo($user);
        $today = today()->toDateString();

        $q = (clone $base)->with(['client', 'order'])->search($request->string('q')->toString());
        match ($request->query('status', 'outstanding')) {
            'outstanding' => $q->outstanding(),
            'partial' => $q->where('status', InvoiceStatus::Partial->value),
            'overdue' => $q->overdue(),
            'paid' => $q->where('status', InvoiceStatus::Paid->value),
            'void' => $q->where('status', InvoiceStatus::Void->value),
            default => null,
        };
        match ($request->query('issued')) {
            'month' => $q->whereDate('issued_at', '>=', today()->startOfMonth()),
            'quarter' => $q->whereDate('issued_at', '>=', today()->subMonths(3)),
            default => null,
        };

        // Ageing of outstanding balances by days since issue
        $buckets = ['0–30 days' => [0, 30], '31–60' => [31, 60], '61–90' => [61, 90], 'Over 90' => [91, 100000]];
        $outstanding = (clone $base)->outstanding()->get(['issued_at', 'total', 'amount_paid']);
        $ageing = collect($buckets)->map(fn ($r) => $outstanding->filter(function ($i) use ($r) {
            $d = $i->issued_at->diffInDays(today());

            return $d >= $r[0] && $d <= $r[1];
        })->sum(fn ($i) => $i->total - $i->amount_paid));

        return view('invoices.index', [
            'invoices' => $q->orderByRaw("case when status in ('unpaid','partial') then 0 else 1 end")->orderBy('due_at')->paginate(15)->withQueryString(),
            'counts' => [
                'outstanding' => (clone $base)->outstanding()->count(),
                'partial' => (clone $base)->where('status', InvoiceStatus::Partial->value)->count(),
                'overdue' => (clone $base)->overdue()->count(),
                'paid' => (clone $base)->where('status', InvoiceStatus::Paid->value)->count(),
            ],
            'outstandingTotal' => $ageing->sum(),
            'ageing' => $ageing,
            'payable' => $user->can('payments.record') ? (clone $base)->outstanding()->with('client')->orderBy('number')->get() : collect(),
            'methods' => PaymentMethod::cases(),
            'uninvoiced' => $user->can('invoices.create')
                ? Order::visibleTo($user)->where('stage', '!=', 'cancelled')->whereDoesntHave('invoices', fn ($i) => $i->where('status', '!=', 'void'))->with('client')->orderBy('number')->get()
                : collect(),
        ]);
    }

    public function store(Request $request, Order $order, OrderService $orders)
    {
        $this->authorize('create', [Invoice::class, $order]);
        $data = $request->validate([
            'due_at' => ['required', 'date', 'after_or_equal:today'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $invoice = DB::transaction(fn () => Invoice::create([
            'number' => Sequence::next('INV', Invoice::class, 'number'),
            'order_id' => $order->id,
            'client_id' => $order->client_id,
            'issued_at' => today(),
            'due_at' => $data['due_at'],
            'subtotal' => $order->subtotal,
            'vat_amount' => $order->vat_amount,
            'total' => $order->total,
            'status' => InvoiceStatus::Unpaid,
            'notes' => $data['notes'] ?? null,
            'created_by' => $request->user()->id,
        ]));
        $orders->log($order, $request->user(), 'invoice', "issued invoice {$invoice->number}", true);

        return redirect()->route('invoices.show', $invoice)->with('status', "Invoice {$invoice->number} issued.");
    }

    public function show(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['order.items', 'client', 'payments.recorder']);

        return view('invoices.show', ['invoice' => $invoice, 'methods' => PaymentMethod::cases()]);
    }

    public function void(Request $request, Invoice $invoice, OrderService $orders)
    {
        $this->authorize('void', $invoice);
        $invoice->update(['status' => InvoiceStatus::Void]);
        $orders->log($invoice->order, $request->user(), 'invoice', "voided invoice {$invoice->number}");

        return redirect()->route('invoices.index')->with('status', "{$invoice->number} voided.");
    }

    public function pdf(Invoice $invoice)
    {
        $this->authorize('view', $invoice);
        $invoice->load(['order.items', 'client', 'payments']);

        return Pdf::loadView('pdf.invoice', ['invoice' => $invoice])->download("{$invoice->number}.pdf");
    }
}
