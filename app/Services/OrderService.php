<?php

namespace App\Services;

use App\Enums\OrderStage;
use App\Models\Order;
use App\Models\OrderActivity;
use App\Models\Product;
use App\Models\User;
use App\Support\Sequence;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(private MaterialPlanner $materials) {}

    /**
     * Normalise raw line items into priced rows.
     *
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    public function priceItems(array $items): array
    {
        $products = Product::whereIn('id', collect($items)->pluck('product_id')->filter())->get()->keyBy('id');

        return collect($items)
            ->filter(fn ($i) => (int) ($i['qty'] ?? 0) > 0 && (filled($i['product_id'] ?? null) || filled($i['description'] ?? null)))
            ->map(function ($i) use ($products) {
                $p = $products->get($i['product_id'] ?? 0);
                $qty = (int) $i['qty'];
                $unit = filled($i['unit_price'] ?? null) ? (int) $i['unit_price'] : (int) ($p?->base_price ?? 0);
                $hoursEach = filled($i['bench_hours'] ?? null) ? (float) $i['bench_hours'] : (float) ($p?->bench_hours ?? 0);

                return [
                    'product_id' => $p?->id,
                    'description' => filled($i['description'] ?? null) ? $i['description'] : ($p ? "{$p->name} · {$p->code}" : 'Custom item'),
                    'details' => $i['details'] ?? $p?->description,
                    'qty' => $qty,
                    'unit_price' => $unit,
                    'bench_hours' => round($hoursEach * $qty, 1),
                    'line_total' => $unit * $qty,
                ];
            })->values()->all();
    }

    /** @return array{subtotal:int, vat_amount:int, total:int, bench_hours:float} */
    public function totals(array $priced): array
    {
        $subtotal = (int) array_sum(array_column($priced, 'line_total'));
        $vat = (int) round($subtotal * (float) config('apex.vat_rate'));

        return [
            'subtotal' => $subtotal,
            'vat_amount' => $vat,
            'total' => $subtotal + $vat,
            'bench_hours' => round((float) array_sum(array_column($priced, 'bench_hours')), 1),
        ];
    }

    public function create(array $data, array $items, User $by, bool $override = false): Order
    {
        return DB::transaction(function () use ($data, $items, $by, $override) {
            $priced = $this->priceItems($items);
            $order = Order::create($data + $this->totals($priced) + [
                'number' => Sequence::next('APX', Order::class, 'number'),
                'stage' => OrderStage::Design,
                'capacity_override_by' => $override ? $by->id : null,
            ]);
            $order->items()->createMany($priced);
            $this->materials->reserve($order);
            $this->log($order, $by, 'created', "booked the order, {$order->items->count()} items", true);
            if ($override) {
                $this->log($order, $by, 'override', 'approved booking above planned workshop capacity');
            }

            return $order;
        });
    }

    public function update(Order $order, array $data, array $items, User $by): Order
    {
        return DB::transaction(function () use ($order, $data, $items, $by) {
            $priced = $this->priceItems($items);
            $order->update($data + $this->totals($priced));
            $order->items()->delete();
            $order->items()->createMany($priced);
            if ($order->stage->isOpen()) {
                $this->materials->reserve($order);
            }
            $this->log($order, $by, 'edited', 'edited the order details');

            return $order->refresh();
        });
    }

    public function moveStage(Order $order, OrderStage $to, User $by, ?string $note = null): Order
    {
        return DB::transaction(function () use ($order, $to, $by, $note) {
            $from = $order->stage;
            $order->stage = $to;
            if ($to === OrderStage::Delivered) {
                $order->delivered_at = now();
                $this->materials->consume($order);
            }
            if ($to === OrderStage::Cancelled) {
                $order->cancelled_at = now();
                $this->materials->release($order);
            }
            if ($to === OrderStage::InProduction && ! $order->production_start) {
                $order->production_start = today();
            }
            $order->save();
            $this->log($order, $by, 'stage', "moved from {$from->label()} to {$to->label()}".($note ? " — {$note}" : ''), true);

            return $order;
        });
    }

    public function log(Order $order, ?User $by, string $type, string $body, bool $clientVisible = false): OrderActivity
    {
        return $order->activities()->create([
            'user_id' => $by?->id,
            'type' => $type,
            'body' => mb_substr($body, 0, 255),
            'client_visible' => $clientVisible,
        ]);
    }
}
