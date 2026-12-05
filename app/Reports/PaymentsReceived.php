<?php

namespace App\Reports;

use App\Models\Payment;
use App\Models\User;
use App\Support\Money;

class PaymentsReceived extends Report
{
    public static function key(): string { return 'payments-received'; }
    public static function title(): string { return 'Payments received'; }
    public static function description(): string { return 'Receipts by method and date'; }
    public static function allows(User $user): bool { return $user->can('reports.finance'); }

    private function payments()
    {
        return Payment::whereBetween('paid_at', [$this->from->toDateString(), $this->to->toDateString()])
            ->whereHas('invoice', fn ($q) => $q->visibleTo($this->user))
            ->with(['invoice.client', 'recorder'])->orderByDesc('paid_at')->get();
    }

    public function columns(): array
    {
        return [['label' => 'Receipt'], ['label' => 'Date'], ['label' => 'Client'], ['label' => 'Invoice'], ['label' => 'Method'],
            ['label' => 'Reference'], ['label' => 'Amount, UGX', 'align' => 'end', 'money' => true]];
    }

    public function rows(): array
    {
        return $this->payments()->map(fn (Payment $p) => [$p->receipt_number, $p->paid_at->format('j M Y'), $p->invoice->client->name,
            $p->invoice->number, $p->method->label(), $p->reference ?? '—', $p->amount])->all();
    }

    public function summary(): array
    {
        $p = $this->payments();

        return collect([['label' => 'Receipts', 'value' => (string) $p->count()], ['label' => 'Collected, UGX', 'value' => Money::short($p->sum('amount'))]])
            ->merge($p->groupBy(fn ($x) => $x->method->label())->map(fn ($g, $k) => ['label' => $k, 'value' => Money::short($g->sum('amount'))])->values())
            ->take(4)->all();
    }
}
