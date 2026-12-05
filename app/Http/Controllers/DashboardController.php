<?php

namespace App\Http\Controllers;

use App\Enums\OrderStage;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\Payment;
use App\Services\CapacityPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke(Request $request, CapacityPlanner $capacity)
    {
        $user = $request->user();
        $today = CarbonImmutable::today();
        $orders = Order::visibleTo($user);

        $bookedThisMonth = (clone $orders)->where('created_at', '>=', $today->startOfMonth())->whereNull('cancelled_at')->sum('total');
        $lastMonthSamePeriod = (clone $orders)->whereBetween('created_at', [$today->subMonthNoOverflow()->startOfMonth(), $today->subMonthNoOverflow()->endOfDay()])->whereNull('cancelled_at')->sum('total');

        $invoices = Invoice::visibleTo($user)->outstanding();
        $outstanding = (clone $invoices)->sum(DB::raw('total - amount_paid'));
        $overdue = (clone $invoices)->whereDate('due_at', '<', $today->toDateString());

        // Revenue collected per month this year
        $monthly = array_fill(1, 12, 0);
        Payment::query()
            ->whereYear('paid_at', $today->year)
            ->whereHas('invoice', fn ($q) => $q->visibleTo($user))
            ->get(['amount', 'paid_at'])
            ->each(function ($p) use (&$monthly) { $monthly[(int) $p->paid_at->format('n')] += $p->amount; });

        $pipeline = collect(OrderStage::pipeline())->mapWithKeys(fn (OrderStage $s) => [
            $s->value => $s === OrderStage::Delivered
                ? (clone $orders)->where('stage', $s->value)->where('delivered_at', '>=', $today->startOfMonth())->count()
                : (clone $orders)->where('stage', $s->value)->count(),
        ]);

        // Last 12 weeks (oldest first) for the KPI sparklines: value booked and orders placed per week
        $weeks = collect(range(11, 0))->map(fn ($i) => $today->startOfWeek()->subWeeks($i));
        $recent = (clone $orders)->whereNull('cancelled_at')->where('created_at', '>=', $weeks->first())->get(['total', 'created_at']);
        $byWeek = $recent->groupBy(fn ($o) => CarbonImmutable::parse($o->created_at)->startOfWeek()->toDateString());
        $bookedWeekly = $weeks->map(fn ($w) => (int) ($byWeek->get($w->toDateString())?->sum('total') ?? 0))->all();
        $ordersWeekly = $weeks->map(fn ($w) => $byWeek->get($w->toDateString())?->count() ?? 0)->all();

        $workload = $capacity->weeklyWorkload();
        $capTotal = $workload->sum('capacity');

        return view('dashboard', [
            'bookedThisMonth' => $bookedThisMonth,
            'bookedDelta' => $lastMonthSamePeriod > 0 ? (int) round(($bookedThisMonth - $lastMonthSamePeriod) / $lastMonthSamePeriod * 100) : null,
            'openCount' => (clone $orders)->open()->count(),
            'awaitingDesign' => (clone $orders)->where('stage', OrderStage::Design->value)->count(),
            'outstanding' => $outstanding,
            'overdueAmount' => (clone $overdue)->sum(DB::raw('total - amount_paid')),
            'overdueCount' => (clone $overdue)->count(),
            'workloadHours' => $workload->sum('hours'),
            'workloadCapacity' => $capTotal,
            'overloaded' => $workload->where('percent', '>', 100)->pluck('name'),
            'monthly' => array_values($monthly),
            'bookedWeekly' => $bookedWeekly,
            'ordersWeekly' => $ordersWeekly,
            'pipeline' => $pipeline,
            'pipelineTotal' => $pipeline->except(OrderStage::Delivered->value)->sum(),
            'dueSoon' => (clone $orders)->open()->with('client')->whereDate('due_date', '<=', $today->addDays(7)->toDateString())->orderBy('due_date')->limit(8)->get(),
            'showFinance' => $user->can('invoices.view'),
        ]);
    }
}
