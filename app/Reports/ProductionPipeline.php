<?php

namespace App\Reports;

use App\Enums\OrderStage;
use App\Models\Order;
use App\Models\User;

class ProductionPipeline extends Report
{
    public static function key(): string { return 'production-pipeline'; }
    public static function title(): string { return 'Production pipeline'; }
    public static function description(): string { return 'Open orders by stage, days in stage, late jobs'; }
    public static function allows(User $user): bool { return $user->can('reports.view') && $user->canAny(['orders.view-all', 'orders.view-own']); }
    public static function dated(): bool { return false; }

    private function orders()
    {
        return Order::visibleTo($this->user)->open()->with(['client', 'craftsman', 'activities' => fn ($q) => $q->where('type', 'stage')])->get()
            ->sortBy(fn ($o) => [$o->stage->position(), $o->due_date->timestamp]);
    }

    public function columns(): array
    {
        return [['label' => 'Order'], ['label' => 'Client'], ['label' => 'Stage'], ['label' => 'Days in stage', 'align' => 'end'],
            ['label' => 'Craftsman'], ['label' => 'Due'], ['label' => 'Status']];
    }

    public function rows(): array
    {
        return $this->orders()->map(function (Order $o) {
            $since = $o->activities->first()?->created_at ?? $o->created_at;

            return [$o->number, $o->client->name, $o->stage->label(), (int) $since->diffInDays(now()),
                $o->craftsman?->name ?? 'Unallocated', $o->due_date->format('j M Y'), $o->isLate() ? 'LATE' : 'On track'];
        })->values()->all();
    }

    public function summary(): array
    {
        $o = $this->orders();

        return collect(OrderStage::open())->map(fn ($s) => ['label' => $s->shortLabel(), 'value' => (string) $o->where('stage', $s)->count()])
            ->push(['label' => 'Late', 'value' => (string) $o->filter->isLate()->count()])->values()->all();
    }
}
