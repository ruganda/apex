<?php

namespace App\Http\Controllers;

use App\Enums\OrderStage;
use App\Enums\Role;
use App\Models\Order;
use App\Models\User;
use App\Services\OrderService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Enum;

class OrderActionController extends Controller
{
    public function __construct(private OrderService $orders) {}

    /** Move an order along the production pipeline. Answers JSON for the workshop board. */
    public function stage(Request $request, Order $order)
    {
        $data = $request->validate(['stage' => ['required', new Enum(OrderStage::class)], 'note' => ['nullable', 'string', 'max:200']]);
        $to = OrderStage::from($data['stage']);
        $this->authorize('moveStage', [$order, $to]);

        $this->orders->moveStage($order, $to, $request->user(), $data['note'] ?? null);
        $msg = "{$order->number} moved to {$to->label()}.";

        return $request->expectsJson()
            ? response()->json(['message' => $msg, 'stage' => $to->value, 'label' => $to->label()])
            : back()->with('status', $msg);
    }

    /** Assign designer / craftsman and the production window. */
    public function allocate(Request $request, Order $order)
    {
        $this->authorize('allocate', $order);
        $role = fn (Role $r) => Rule::exists('model_has_roles', 'model_id')->where('role_id', \Spatie\Permission\Models\Role::findByName($r->value)->id);
        $data = $request->validate([
            'designer_id' => ['nullable', $role(Role::Designer)],
            'craftsman_id' => ['nullable', $role(Role::Craftsman)],
            'production_start' => ['nullable', 'date'],
            'production_end' => ['nullable', 'date', 'after_or_equal:production_start'],
        ]);
        $order->update($data);
        $names = collect([$order->designer?->name, $order->craftsman?->name])->filter()->implode(' and ');
        $this->orders->log($order, $request->user(), 'assignment', 'allocated the job'.($names ? " to {$names}" : '')
            .($order->production_start ? ', bench '.$order->production_start->format('j M').'–'.($order->production_end?->format('j M') ?? $order->due_date->format('j M')) : ''));

        return back()->with('status', 'Production allocation saved.');
    }

    public function cancel(Request $request, Order $order)
    {
        $this->authorize('cancel', $order);
        $data = $request->validate(['reason' => ['required', 'string', 'max:200']]);
        $this->orders->moveStage($order, OrderStage::Cancelled, $request->user(), $data['reason']);

        return back()->with('status', "{$order->number} cancelled. Reserved materials released.");
    }

    public function note(Request $request, Order $order)
    {
        $this->authorize('comment', $order);
        $data = $request->validate(['body' => ['required', 'string', 'max:255']]);
        $this->orders->log($order, $request->user(), 'note', $data['body']);

        return back()->with('status', 'Note posted.');
    }

    public function hours(Request $request, Order $order)
    {
        $this->authorize('logHours', $order);
        $data = $request->validate([
            'hours' => ['required', 'numeric', 'min:0.5', 'max:16'],
            'work_date' => ['required', 'date', 'before_or_equal:today', 'after:-14 days'],
            'note' => ['nullable', 'string', 'max:200'],
        ]);
        $order->workLogs()->create($data + ['user_id' => $request->user()->id]);
        $this->orders->log($order, $request->user(), 'hours', "logged {$data['hours']}h".(! empty($data['note']) ? " — {$data['note']}" : ''));

        return $request->expectsJson()
            ? response()->json(['message' => 'Hours logged.', 'logged' => $order->loggedHours(), 'percent' => $order->progressPercent()])
            : back()->with('status', 'Hours logged.');
    }
}
