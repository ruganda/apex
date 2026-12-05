<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Services\CapacityPlanner;

/** Real-time craftsman workload, polled by the dashboard. */
class WorkloadController extends Controller
{
    public function __invoke(CapacityPlanner $capacity)
    {
        return response()->json([
            'updated_at' => now()->toIso8601String(),
            'planning_limit' => (float) config('apex.planning_limit'),
            'craftsmen' => $capacity->weeklyWorkload(),
        ]);
    }
}
