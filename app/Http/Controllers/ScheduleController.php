<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Order;
use App\Models\User;
use App\Services\CapacityPlanner;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    public function __invoke(Request $request, CapacityPlanner $capacity)
    {
        $user = $request->user();
        $weeks = (int) min(4, max(1, $request->integer('weeks', 2)));
        $from = CarbonImmutable::parse($request->query('from', today()->toDateString()))->startOfWeek();

        $grid = $capacity->grid($from, $weeks * 5);
        if (! $user->can('production.allocate')) {
            $grid['rows'] = $grid['rows']->where('user.id', $user->id)->values();
        }

        return view('schedule.index', [
            'grid' => $grid,
            'from' => $from,
            'weeks' => $weeks,
            'canAllocate' => $user->can('production.allocate'),
            'unallocated' => $user->can('production.allocate')
                ? Order::open()->where(fn ($q) => $q->whereNull('craftsman_id')->orWhereNull('designer_id'))->with('client')->orderBy('due_date')->get()
                : collect(),
            'allocated' => Order::open()->whereNotNull('craftsman_id')->when(! $user->can('production.allocate'), fn ($q) => $q->where('craftsman_id', $user->id))
                ->with(['client', 'craftsman', 'workLogs'])->orderBy('due_date')->get(),
            'designers' => User::withRole(Role::Designer)->where('is_active', true)->orderBy('name')->get(),
            'craftsmen' => User::withRole(Role::Craftsman)->where('is_active', true)->orderBy('name')->get(),
        ]);
    }
}
