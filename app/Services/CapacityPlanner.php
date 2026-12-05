<?php

namespace App\Services;

use App\Enums\OrderStage;
use App\Enums\Role;
use App\Models\Order;
use App\Models\User;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;

/**
 * Workshop capacity model.
 *
 * Every active craftsman offers weekly_capacity_hours / 5 per weekday. Each open order's
 * remaining bench hours are spread evenly over the weekdays between today (or its planned
 * production start) and its production end (or due date). We plan to at most
 * config('apex.planning_limit') of raw capacity.
 */
class CapacityPlanner
{
    /** @var Collection<int, Order>|null */
    private ?Collection $openOrders = null;

    private ?Collection $craftsmenCache = null;

    public function craftsmen(): Collection
    {
        return $this->craftsmenCache ??= User::withRole(Role::Craftsman)->where('is_active', true)->orderBy('team')->orderBy('name')->get();
    }

    public function dailyCapacity(User $u): float
    {
        return $u->weekly_capacity_hours / 5;
    }

    public static function workdays(CarbonInterface $from, CarbonInterface $to): int
    {
        $from = CarbonImmutable::parse($from)->startOfDay();
        $to = CarbonImmutable::parse($to)->startOfDay();
        if ($to->lt($from)) {
            return 0;
        }
        $n = 0;
        for ($d = $from; $d->lte($to); $d = $d->addDay()) {
            if (! $d->isWeekend()) {
                $n++;
            }
        }

        return $n;
    }

    private function openOrders(): Collection
    {
        return $this->openOrders ??= Order::query()
            ->whereIn('stage', array_map(fn ($s) => $s->value, OrderStage::open()))
            ->with('workLogs')
            ->get();
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} planned window for an order's remaining work */
    private function window(Order $o): array
    {
        $today = CarbonImmutable::today();
        $start = $o->production_start && $o->production_start->gt($today) ? CarbonImmutable::parse($o->production_start) : $today;
        $end = CarbonImmutable::parse($o->production_end ?? $o->due_date);
        if ($end->lt($start)) {
            $end = $start; // late work lands today
        }

        return [$start, $end];
    }

    /** Planned hours per day for one craftsman: ['2026-12-08' => 6.5, ...] */
    public function plannedByDay(User $craftsman, CarbonInterface $from, int $days): array
    {
        $from = CarbonImmutable::parse($from)->startOfDay();
        $out = [];
        for ($i = 0; $i < $days; $i++) {
            $out[$from->addDays($i)->toDateString()] = 0.0;
        }
        foreach ($this->openOrders()->where('craftsman_id', $craftsman->id) as $o) {
            $remaining = $o->remainingHours();
            if ($remaining <= 0) {
                continue;
            }
            [$s, $e] = $this->window($o);
            $wd = max(1, self::workdays($s, $e));
            $perDay = $remaining / $wd;
            foreach ($out as $date => $_) {
                $d = CarbonImmutable::parse($date);
                if (! $d->isWeekend() && $d->betweenIncluded($s, $e)) {
                    $out[$date] += $perDay;
                }
            }
        }

        return $out;
    }

    /**
     * Grid for the schedule page: rows of craftsmen with per-day load level.
     * Level: 0 free, 1 ≤25%, 2 ≤50%, 3 ≤85%, 4 ≤100%, x over.
     */
    public function grid(CarbonInterface $from, int $days = 10): array
    {
        $from = CarbonImmutable::parse($from)->startOfDay();
        $dates = [];
        for ($d = $from; count($dates) < $days; $d = $d->addDay()) {
            if (! $d->isWeekend()) {
                $dates[] = $d;
            }
        }
        $span = $from->diffInDays(end($dates)) + 1;

        $rows = $this->craftsmen()->map(function (User $u) use ($from, $span, $dates) {
            $planned = $this->plannedByDay($u, $from, (int) $span);
            $cap = $this->dailyCapacity($u);

            return [
                'user' => $u,
                'cells' => array_map(function (CarbonImmutable $d) use ($planned, $cap) {
                    $h = $planned[$d->toDateString()] ?? 0;

                    return ['date' => $d, 'hours' => round($h, 1), 'level' => self::level($h, $cap)];
                }, $dates),
            ];
        });

        return ['dates' => $dates, 'rows' => $rows];
    }

    public static function level(float $hours, float $cap): string
    {
        if ($hours <= 0.05) {
            return '0';
        }
        $r = $hours / max($cap, 0.1);

        return match (true) {
            $r > 1.0 => 'x',
            $r > 0.85 => '4',
            $r > 0.5 => '3',
            $r > 0.25 => '2',
            default => '1',
        };
    }

    /** This week's load per craftsman: logged so far + planned for the remaining weekdays. */
    public function weeklyWorkload(): Collection
    {
        $monday = CarbonImmutable::today()->startOfWeek();
        $today = CarbonImmutable::today();

        return $this->craftsmen()->map(function (User $u) use ($monday, $today) {
            $logged = (float) $u->workLogs()->whereBetween('work_date', [$monday->toDateString(), $today->subDay()->toDateString()])->sum('hours');
            $planned = array_sum($this->plannedByDay($u, $today, (int) $today->diffInDays($monday->addDays(4)) + 1));
            $hours = round($logged + $planned, 1);

            return [
                'id' => $u->id,
                'initials' => $u->initials(),
                'name' => $u->name,
                'team' => $u->team,
                'hours' => $hours,
                'capacity' => $u->weekly_capacity_hours,
                'percent' => (int) round($hours / max(1, $u->weekly_capacity_hours) * 100),
                'open_jobs' => $this->openOrders()->where('craftsman_id', $u->id)->count(),
            ];
        })->values();
    }

    /**
     * Can the workshop absorb $hours more work by $due?
     *
     * @return array{feasible: bool, needed: float, committed: float, available: float, utilisation: int, earliest: ?CarbonImmutable}
     */
    public function feasibility(float $hours, CarbonInterface $due, ?int $excludeOrderId = null): array
    {
        $check = function (CarbonImmutable $due) use ($hours, $excludeOrderId) {
            $today = CarbonImmutable::today();
            $from = $today->addDay();
            $limit = (float) config('apex.planning_limit');
            $dailyCap = $this->craftsmen()->sum(fn (User $u) => $this->dailyCapacity($u));
            $available = self::workdays($from, $due) * $dailyCap * $limit;

            $committed = 0.0;
            foreach ($this->openOrders() as $o) {
                if ($o->id === $excludeOrderId) {
                    continue;
                }
                $remaining = $o->remainingHours();
                if ($remaining <= 0) {
                    continue;
                }
                [$s, $e] = $this->window($o);
                $total = max(1, self::workdays($s, $e));
                $inWindow = $e->lte($due) ? $total : self::workdays($s, $due);
                $committed += $remaining * min(1, $inWindow / $total);
            }

            return [$committed + $hours <= $available, $committed, $available];
        };

        $due = CarbonImmutable::parse($due)->startOfDay();
        [$ok, $committed, $available] = $check($due);

        $earliest = null;
        $probe = CarbonImmutable::today()->addDay();
        for ($i = 0; $i < 180; $i++, $probe = $probe->addDay()) {
            if ($probe->isWeekend()) {
                continue;
            }
            if ($check($probe)[0]) {
                $earliest = $probe;
                break;
            }
        }

        return [
            'feasible' => $ok,
            'needed' => round($hours, 1),
            'committed' => round($committed, 1),
            'available' => round($available, 1),
            'utilisation' => $available > 0 ? (int) round(($committed + $hours) / $available * 100) : 100,
            'earliest' => $earliest,
        ];
    }
}
