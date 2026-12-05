<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class LookupController extends Controller
{
    /** Client typeahead for the order form. */
    public function clients(Request $request)
    {
        abort_unless($request->user()->canAny(['orders.create', 'clients.view']), 403);
        $term = trim((string) $request->query('q'));
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return response()->json(['results' => Client::query()
            ->when($term !== '', fn ($q) => $q->where('name', 'like', $like)->orWhere('contact_name', 'like', $like))
            ->withCount('orders')->orderBy('name')->limit(8)->get()
            ->map(fn (Client $c) => [
                'id' => $c->id, 'name' => $c->name, 'initials' => $c->initials(), 'orders' => $c->orders_count,
                'contact' => trim(($c->contact_name ?? '').($c->contact_role ? ' · '.$c->contact_role : '')), 'address' => $c->address,
            ])]);
    }
}
