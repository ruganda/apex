<?php

namespace App\Reports;

use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use App\Support\Money;

class MonthlyRevenue extends Report
{
    public static function key(): string { return 'monthly-revenue'; }
    public static function title(): string { return 'Monthly revenue'; }
    public static function description(): string { return 'Collected vs. booked, month by month'; }
    public static function allows(User $user): bool { return $user->can('reports.finance'); }

    private function data(): array
    {
        $rows = [];
        for ($m = $this->from->startOfMonth(); $m->lte($this->to); $m = $m->addMonth()) {
            $end = $m->endOfMonth();
            $booked = (int) Order::visibleTo($this->user)->whereNull('cancelled_at')->whereBetween('created_at', [$m, $end])->sum('total');
            $collected = (int) Payment::whereBetween('paid_at', [$m->toDateString(), $end->toDateString()])->whereHas('invoice', fn ($q) => $q->visibleTo($this->user))->sum('amount');
            $orders = Order::visibleTo($this->user)->whereNull('cancelled_at')->whereBetween('created_at', [$m, $end])->count();
            $rows[] = [$m->format('M Y'), $orders, $booked, $collected, $booked > 0 ? round($collected / $booked * 100) : 0];
        }

        return $rows;
    }

    public function columns(): array
    {
        return [['label' => 'Month'], ['label' => 'Orders', 'align' => 'end'], ['label' => 'Booked, UGX', 'align' => 'end', 'money' => true],
            ['label' => 'Collected, UGX', 'align' => 'end', 'money' => true], ['label' => 'Collected / booked %', 'align' => 'end']];
    }

    public function rows(): array { return $this->data(); }

    public function summary(): array
    {
        $r = collect($this->data());
        $best = $r->sortByDesc(3)->first();

        return [
            ['label' => 'Booked, UGX', 'value' => Money::short($r->sum(2))],
            ['label' => 'Collected, UGX', 'value' => Money::short($r->sum(3))],
            ['label' => 'Best month', 'value' => $best ? $best[0] : '—'],
            ['label' => 'Orders', 'value' => (string) $r->sum(1)],
        ];
    }
}
