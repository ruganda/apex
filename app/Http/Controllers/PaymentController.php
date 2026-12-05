<?php

namespace App\Http\Controllers;

use App\Enums\PaymentMethod;
use App\Models\Invoice;
use App\Models\Payment;
use App\Services\OrderService;
use App\Support\Money;
use App\Support\Sequence;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rules\Enum;

class PaymentController extends Controller
{
    public function store(Request $request, Invoice $invoice, OrderService $orders)
    {
        $this->authorize('recordPayment', $invoice);
        $request->merge(['amount' => (int) preg_replace('/\D/', '', (string) $request->input('amount'))]);
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1', 'max:'.$invoice->balance()],
            'method' => ['required', new Enum(PaymentMethod::class)],
            'reference' => ['nullable', 'string', 'max:64', 'required_if:method,bank_transfer,cheque,mobile_money'],
            'paid_at' => ['required', 'date', 'before_or_equal:today'],
            'proof' => ['nullable', 'file', 'max:5120', 'mimes:pdf,png,jpg,jpeg'],
            'notes' => ['nullable', 'string', 'max:255'],
        ], ['amount.max' => 'The amount cannot exceed the balance of '.Money::format($invoice->balance()).'.']);

        $payment = DB::transaction(function () use ($data, $invoice, $request) {
            $payment = $invoice->payments()->create([
                'receipt_number' => Sequence::next('RCP', Payment::class, 'receipt_number'),
                'amount' => $data['amount'],
                'method' => $data['method'],
                'reference' => $data['reference'] ?? null,
                'paid_at' => $data['paid_at'],
                'notes' => $data['notes'] ?? null,
                'proof_path' => $request->file('proof')?->store("payments/{$invoice->number}", 'local'),
                'recorded_by' => $request->user()->id,
            ]);
            $invoice->refreshTotals();

            return $payment;
        });

        $orders->log($invoice->order, $request->user(), 'payment', 'recorded '.$payment->method->label().' of UGX '.Money::format($payment->amount)." ({$payment->receipt_number})", true);

        return back()->with('status', "Payment recorded. Receipt {$payment->receipt_number} issued.");
    }

    public function pdf(Payment $payment)
    {
        $this->authorize('view', $payment->invoice);
        $payment->load(['invoice.client', 'invoice.order', 'recorder']);

        return Pdf::loadView('pdf.receipt', ['payment' => $payment])->download("{$payment->receipt_number}.pdf");
    }
}
