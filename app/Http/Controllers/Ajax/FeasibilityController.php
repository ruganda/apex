<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\CapacityPlanner;
use App\Services\MaterialPlanner;
use App\Services\OrderService;
use App\Support\Money;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

/** Live material-availability and workshop-capacity check for the order form. */
class FeasibilityController extends Controller
{
    public function __invoke(Request $request, MaterialPlanner $materials, CapacityPlanner $capacity, OrderService $orders)
    {
        $data = $request->validate([
            'due_date' => ['nullable', 'date'],
            'order' => ['nullable', 'string', 'exists:orders,number'],
            'items' => ['array'],
            'items.*.product_id' => ['nullable', 'integer'],
            'items.*.qty' => ['nullable', 'integer', 'min:0'],
            'items.*.unit_price' => ['nullable', 'integer', 'min:0'],
            'items.*.bench_hours' => ['nullable', 'numeric', 'min:0'],
            'items.*.description' => ['nullable', 'string'],
        ]);
        $order = isset($data['order']) ? Order::where('number', $data['order'])->first() : null;
        if ($order) {
            $this->authorize('update', $order);
        }

        $items = $data['items'] ?? [];
        $priced = $orders->priceItems($items);
        $totals = $orders->totals($priced);

        $mat = $materials->requirements($items, $order)->map(fn ($r) => [
            'name' => $r['material']->name,
            'unit' => $r['material']->unit,
            'needed' => $r['needed'],
            'free' => $r['free'],
            'state' => $r['state'],
        ]);

        $cap = null;
        if (! empty($data['due_date']) && $totals['bench_hours'] > 0) {
            $c = $capacity->feasibility($totals['bench_hours'], Carbon::parse($data['due_date']), $order?->id);
            $cap = ['feasible' => $c['feasible'], 'needed' => $c['needed'], 'committed' => $c['committed'], 'available' => $c['available'],
                'utilisation' => $c['utilisation'], 'earliest' => $c['earliest']?->toDateString(), 'earliest_label' => $c['earliest']?->format('D j M')];
        }

        $short = $mat->where('state', 'bad');
        $verdict = match (true) {
            $cap === null => ['level' => 'idle', 'text' => 'Add items and a delivery date to check feasibility.'],
            ! $cap['feasible'] => ['level' => 'danger', 'text' => "Not enough bench time. {$cap['needed']} h do not fit before this date. Earliest safe date: ".($cap['earliest_label'] ?? 'none in 6 months').'.'],
            $short->isNotEmpty() => ['level' => 'warn', 'text' => 'Capacity is fine, but '.$short->pluck('name')->implode(', ').' must be purchased first.'],
            $mat->where('state', 'warn')->isNotEmpty() => ['level' => 'warn', 'text' => "Feasible. {$cap['needed']} h fit in the plan; some materials will drop below reorder level."],
            default => ['level' => 'ok', 'text' => "Feasible. {$cap['needed']} bench hours fit, and all materials are in stock."],
        };

        return response()->json([
            'materials' => $mat->values(),
            'capacity' => $cap,
            'verdict' => $verdict,
            'totals' => $totals + ['subtotal_label' => Money::format($totals['subtotal']), 'total_label' => Money::format($totals['total'])],
            'lines' => array_map(fn ($l) => ['bench_hours' => $l['bench_hours'], 'line_total' => Money::format($l['line_total'])], $priced),
        ]);
    }
}
