<?php

namespace App\Services;

use App\Models\Material;
use App\Models\MaterialReservation;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class MaterialPlanner
{
    /**
     * Materials needed for a set of line items, checked against free stock.
     *
     * @param  array<int, array{product_id?: int|null, qty?: int|string|null}>  $items
     * @return Collection<int, array{material: Material, needed: float, free: float, state: string}>
     */
    public function requirements(array $items, ?Order $ignoreReservationsOf = null): Collection
    {
        $needed = [];
        $products = Product::with('materials')->whereIn('id', collect($items)->pluck('product_id')->filter())->get()->keyBy('id');

        foreach ($items as $item) {
            $product = $products->get($item['product_id'] ?? 0);
            $qty = (int) ($item['qty'] ?? 0);
            if (! $product || $qty <= 0) {
                continue;
            }
            foreach ($product->materials as $m) {
                $needed[$m->id] = ($needed[$m->id] ?? 0) + $m->pivot->qty_per_unit * $qty;
            }
        }

        $own = $ignoreReservationsOf
            ? $ignoreReservationsOf->reservations()->whereNull('consumed_at')->pluck('qty', 'material_id')
            : collect();

        return Material::whereIn('id', array_keys($needed))->orderBy('name')->get()->map(function (Material $m) use ($needed, $own) {
            $free = $m->freeQty() + (float) ($own[$m->id] ?? 0);
            $need = round($needed[$m->id], 2);

            return [
                'material' => $m,
                'needed' => $need,
                'free' => round($free, 2),
                'state' => $need <= $free ? ($free - $need <= $m->reorder_level ? 'warn' : 'ok') : 'bad',
            ];
        })->values();
    }

    /** Reserve stock for an order (replaces any previous unconsumed reservation). */
    public function reserve(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $this->release($order);
            $items = $order->items()->get(['product_id', 'qty'])->toArray();
            foreach ($this->requirements($items) as $row) {
                $qty = min($row['needed'], $row['free']);
                if ($qty <= 0) {
                    continue;
                }
                MaterialReservation::create(['order_id' => $order->id, 'material_id' => $row['material']->id, 'qty' => $qty]);
                $row['material']->increment('reserved_qty', $qty);
            }
        });
    }

    public function release(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->reservations()->whereNull('consumed_at')->with('material')->get() as $r) {
                $r->material->update(['reserved_qty' => max(0, $r->material->reserved_qty - $r->qty)]);
                $r->delete();
            }
        });
    }

    /** On delivery the reserved stock leaves the warehouse. */
    public function consume(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->reservations()->whereNull('consumed_at')->with('material')->get() as $r) {
                $r->material->update([
                    'reserved_qty' => max(0, $r->material->reserved_qty - $r->qty),
                    'stock_qty' => max(0, $r->material->stock_qty - $r->qty),
                ]);
                $r->update(['consumed_at' => now()]);
            }
        });
    }
}
