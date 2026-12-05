<?php

namespace App\Http\Controllers;

use App\Enums\OrderStage;
use App\Models\Order;
use App\Policies\OrderPolicy;
use Illuminate\Http\Request;

/** Kanban board for designers and craftsmen (and the whole workshop for operations). */
class WorkshopController extends Controller
{
    public function __invoke(Request $request, OrderPolicy $policy)
    {
        $user = $request->user();
        $canSeeAll = $user->can('orders.view-all');
        $scope = $canSeeAll && $request->query('view') !== 'mine' ? 'all' : 'mine';

        $q = Order::open()->with(['client', 'workLogs', 'craftsman', 'revisions', 'items.product.category', 'reservations.material']);
        $scope === 'mine' ? $q->where(fn ($w) => $w->where('craftsman_id', $user->id)->orWhere('designer_id', $user->id)) : $q->visibleTo($user);
        $orders = $q->orderBy('due_date')->get();

        $lanes = collect([OrderStage::Design, OrderStage::DesignApproved, OrderStage::InProduction, OrderStage::QualityCheck, OrderStage::Ready])
            ->map(fn (OrderStage $s) => ['stage' => $s, 'orders' => $orders->where('stage', $s)->values()]);

        // Lanes are only shown if the user has work in them or can act on them.
        if ($scope === 'mine' && ! $user->can('designs.upload')) {
            $lanes = $lanes->reject(fn ($l) => $l['stage'] === OrderStage::Design && $l['orders']->isEmpty());
        }

        $monday = today()->startOfWeek();
        $weekHours = (float) $user->workLogs()->whereDate('work_date', '>=', $monday)->sum('hours');

        return view('workshop.index', [
            'lanes' => $lanes->values(),
            'scope' => $scope,
            'canSeeAll' => $canSeeAll,
            'weekHours' => $weekHours,
            'capacity' => $user->weekly_capacity_hours,
            'transitions' => $orders->mapWithKeys(fn (Order $o) => [$o->id => array_map(fn ($s) => $s->value, $policy->transitionsFor($user, $o))]),
        ]);
    }
}
