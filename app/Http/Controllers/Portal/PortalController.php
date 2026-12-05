<?php

namespace App\Http\Controllers\Portal;

use App\Enums\OrderStage;
use App\Enums\RevisionStatus;
use App\Http\Controllers\Controller;
use App\Models\DesignRevision;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PortalController extends Controller
{
    public function home(Request $request)
    {
        $client = $request->user()->client;
        abort_unless($client, 403, 'Your login is not linked to a client account yet.');

        $orders = $client->orders()->with(['invoice', 'revisions'])->latest()->get();
        $focus = $orders->first(fn (Order $o) => $o->stage->isOpen()) ?? $orders->first();
        $invoices = $client->invoices()->where('status', '!=', 'void')->with('payments')->latest('issued_at')->get();

        $documents = collect();
        foreach ($invoices as $inv) {
            $documents->push(['kind' => 'invoice', 'number' => $inv->number, 'label' => 'Invoice · '.$inv->order->title, 'date' => $inv->issued_at, 'amount' => $inv->total, 'url' => route('invoices.pdf', $inv)]);
            foreach ($inv->payments as $p) {
                $documents->push(['kind' => 'receipt', 'number' => $p->receipt_number, 'label' => 'Receipt · '.$p->method->label(), 'date' => $p->paid_at, 'amount' => $p->amount, 'url' => route('payments.pdf', $p)]);
            }
        }

        return view('portal.home', [
            'client' => $client,
            'orders' => $orders,
            'focus' => $focus,
            'openInvoice' => $invoices->first(fn (Invoice $i) => $i->balance() > 0),
            'documents' => $documents->sortByDesc('date')->values(),
            'drawings' => DesignRevision::whereIn('order_id', $orders->pluck('id'))->whereNotNull('file_path')->with('order')->latest()->get(),
            'manager' => $focus?->salesAgent,
        ]);
    }

    public function order(Request $request, Order $order)
    {
        $this->authorize('viewAsClient', $order);
        $order->load(['items', 'revisions', 'invoice.payments', 'salesAgent', 'activities' => fn ($q) => $q->where('client_visible', true)->with('user')]);

        return view('portal.order', ['order' => $order]);
    }

    public function review(Request $request, DesignRevision $revision, OrderService $orders)
    {
        $order = $revision->order;
        $this->authorize('viewAsClient', $order);
        abort_unless($revision->status === RevisionStatus::Pending, 422, 'This revision has already been reviewed.');

        $data = $request->validate([
            'decision' => ['required', Rule::in(['approve', 'changes'])],
            'comment' => ['nullable', 'string', 'max:500', 'required_if:decision,changes'],
        ]);

        $approved = $data['decision'] === 'approve';
        $revision->update([
            'status' => $approved ? RevisionStatus::Approved : RevisionStatus::ChangesRequested,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'notes' => trim(($revision->notes ? $revision->notes."\n\n" : '').($data['comment'] ? 'Client: '.$data['comment'] : '')) ?: null,
        ]);

        $orders->log($order, $request->user(), 'revision', ($approved ? 'approved' : 'requested changes to')." drawing rev {$revision->revision}", true);
        if ($approved && $order->stage === OrderStage::Design) {
            $orders->moveStage($order, OrderStage::DesignApproved, $request->user(), "client approved rev {$revision->revision}");
        }

        return back()->with('status', $approved ? 'Thank you — the drawing is approved and goes to the workshop.' : 'Your comments were sent to the designer.');
    }
}
