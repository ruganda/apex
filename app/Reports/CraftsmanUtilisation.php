<?php

namespace App\Reports;

use App\Enums\Role;
use App\Models\User;
use App\Services\CapacityPlanner;

class CraftsmanUtilisation extends Report
{
    public static function key(): string { return 'craftsman-utilisation'; }
    public static function title(): string { return 'Craftsman utilisation'; }
    public static function description(): string { return 'Hours logged against bench capacity'; }
    public static function allows(User $user): bool { return $user->can('reports.view') && $user->can('orders.view-all'); }

    private function data()
    {
        $days = CapacityPlanner::workdays($this->from, $this->to);

        return User::withRole(Role::Craftsman)->orderBy('name')->get()->map(function (User $u) use ($days) {
            $logged = (float) $u->workLogs()->whereBetween('work_date', [$this->from->toDateString(), $this->to->toDateString()])->sum('hours');
            $cap = round($u->weekly_capacity_hours / 5 * $days, 1);
            $jobs = $u->workLogs()->whereBetween('work_date', [$this->from->toDateString(), $this->to->toDateString()])->distinct('order_id')->count('order_id');

            return [$u->name, $u->team ?? '—', $jobs, $logged, $cap, $cap > 0 ? round($logged / $cap * 100) : 0];
        });
    }

    public function columns(): array
    {
        return [['label' => 'Craftsman'], ['label' => 'Bench / team'], ['label' => 'Jobs worked', 'align' => 'end'],
            ['label' => 'Hours logged', 'align' => 'end'], ['label' => 'Capacity, h', 'align' => 'end'], ['label' => 'Utilisation %', 'align' => 'end']];
    }

    public function rows(): array { return $this->data()->all(); }

    public function summary(): array
    {
        $d = $this->data();
        $logged = $d->sum(3);
        $cap = $d->sum(4);

        return [
            ['label' => 'Craftsmen', 'value' => (string) $d->count()],
            ['label' => 'Hours logged', 'value' => number_format($logged)],
            ['label' => 'Capacity, h', 'value' => number_format($cap)],
            ['label' => 'Utilisation', 'value' => ($cap > 0 ? round($logged / $cap * 100) : 0).'%'],
        ];
    }
}
