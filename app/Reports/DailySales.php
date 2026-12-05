<?php

namespace App\Reports;

use App\Models\Order;
use App\Models\User;
use App\Support\Money;

class DailySales extends Report
{
    public static function key(): string { return 'daily-sales'; }
    public static function title(): string { return 'Daily sales'; }
    public static function description(): string { return 'Orders booked per day, by agent and product line'; }
    public static function allows(User $user): bool { return $user->can('reports.view') && $user->canAny(['orders.view-all', 'orders.view-own']); }

    private ?array $cache = null;

    private function data(): array
    {
        if ($this->cache) {
            return $this->cache;
        }
        $orders = Order::visibleTo($this->user)->whereNull('cancelled_at')
            ->whereBetween('created_at', [$this->from->startOfDay(), $this->to->endOfDay()])
            ->with(['salesAgent', 'items.product.category'])->get();

        $rows = [];
        for ($d = $this->to; $d->gte($this->from); $d = $d->subDay()) {
            if ($d->isWeekend()) {
                continue;
            }
            $day = $orders->filter(fn ($o) => $o->created_at->isSameDay($d));
            $top = $day->flatMap->items->groupBy(fn ($i) => $i->product?->category?->name ?? 'Custom')->map->sum('line_total')->sortDesc()->keys()->first();
            $rows[] = [
                $d->format('D j M'),
                $day->count(),
                $top ?? '—',
                $day->map(fn ($o) => $o->salesAgent->initials())->unique()->implode(', ') ?: '—',
                (int) $day->sum('total'),
                (int) $day->sum(fn ($o) => round($o->total * $o->deposit_percent / 100)),
            ];
        }

        return $this->cache = ['rows' => $rows, 'orders' => $orders];
    }

    public function columns(): array
    {
        return [['label' => 'Date'], ['label' => 'Orders', 'align' => 'end'], ['label' => 'Top line'], ['label' => 'Agents'],
            ['label' => 'Booked, UGX', 'align' => 'end', 'money' => true], ['label' => 'Deposits due, UGX', 'align' => 'end', 'money' => true]];
    }

    public function rows(): array { return $this->data()['rows']; }

    public function summary(): array
    {
        $o = $this->data()['orders'];
        $n = $o->count();

        return [
            ['label' => 'Orders', 'value' => (string) $n],
            ['label' => 'Booked, UGX', 'value' => Money::short($o->sum('total'))],
            ['label' => 'Avg. order', 'value' => $n ? Money::short($o->sum('total') / $n) : '0'],
            ['label' => 'Bench hours sold', 'value' => number_format($o->sum('bench_hours'))],
        ];
    }
}
