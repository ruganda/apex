<?php

namespace App\Http\Controllers\Ajax;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Order;
use App\Support\Money;
use Illuminate\Http\Request;

/** Instant search across the records the user is allowed to see. */
class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $term = trim((string) $request->query('q'));
        if (mb_strlen($term) < 2) {
            return response()->json(['results' => []]);
        }
        $user = $request->user();
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';
        $results = [];

        if ($user->can('clients.view')) {
            foreach (Client::where('name', 'like', $like)->orWhere('contact_name', 'like', $like)->withCount('orders')->limit(4)->get() as $c) {
                $results[] = ['group' => 'Clients', 'label' => $c->name, 'meta' => $c->orders_count.' orders', 'icon' => 'fa-regular fa-building', 'url' => route('clients.show', $c)];
            }
        }
        if ($user->can('viewAny', Order::class)) {
            foreach (Order::visibleTo($user)->search($term)->with('client')->latest()->limit(5)->get() as $o) {
                $results[] = ['group' => 'Orders', 'label' => "{$o->number} · {$o->title}", 'meta' => $o->stage->label(), 'icon' => 'fa-regular fa-folder-open', 'url' => route('orders.show', $o)];
            }
        }
        if ($user->can('invoices.view')) {
            foreach (Invoice::visibleTo($user)->search($term)->with('client')->latest('issued_at')->limit(4)->get() as $i) {
                $meta = $i->balance() > 0 ? Money::short($i->balance()).' due' : $i->status->label();
                $results[] = ['group' => 'Invoices', 'label' => "{$i->number} · {$i->client->name}", 'meta' => $meta, 'icon' => 'fa-regular fa-file-lines', 'url' => route('invoices.show', $i)];
            }
        }

        return response()->json(['results' => $results]);
    }
}
