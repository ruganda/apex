<?php

namespace App\Reports;

use App\Models\Invoice;
use App\Models\User;
use App\Support\Money;

class UnpaidInvoices extends Report
{
    public static function key(): string { return 'unpaid-invoices'; }
    public static function title(): string { return 'Unpaid invoices'; }
    public static function description(): string { return 'Balances by client with ageing buckets'; }
    public static function allows(User $user): bool { return $user->can('reports.finance'); }
    public static function dated(): bool { return false; }

    private function invoices()
    {
        return Invoice::visibleTo($this->user)->outstanding()->with(['client', 'order'])->orderBy('due_at')->get();
    }

    public static function bucket(int $days): string
    {
        return match (true) { $days <= 30 => '0–30', $days <= 60 => '31–60', $days <= 90 => '61–90', default => '90+' };
    }

    public function columns(): array
    {
        return [['label' => 'Invoice'], ['label' => 'Client'], ['label' => 'Order'], ['label' => 'Issued'], ['label' => 'Due'],
            ['label' => 'Age (days)', 'align' => 'end'], ['label' => 'Bucket'],
            ['label' => 'Total, UGX', 'align' => 'end', 'money' => true], ['label' => 'Balance, UGX', 'align' => 'end', 'money' => true]];
    }

    public function rows(): array
    {
        return $this->invoices()->map(function (Invoice $i) {
            $age = (int) $i->issued_at->diffInDays(today());

            return [$i->number, $i->client->name, $i->order->number, $i->issued_at->format('j M Y'), $i->due_at->format('j M Y'),
                $age, self::bucket($age), $i->total, $i->balance()];
        })->all();
    }

    public function summary(): array
    {
        $inv = $this->invoices();

        return [
            ['label' => 'Invoices', 'value' => (string) $inv->count()],
            ['label' => 'Outstanding, UGX', 'value' => Money::short($inv->sum(fn ($i) => $i->balance()))],
            ['label' => 'Overdue', 'value' => (string) $inv->filter->isOverdue()->count()],
            ['label' => 'Over 90 days, UGX', 'value' => Money::short($inv->filter(fn ($i) => $i->issued_at->diffInDays(today()) > 90)->sum(fn ($i) => $i->balance()))],
        ];
    }
}
