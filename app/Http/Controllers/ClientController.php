<?php

namespace App\Http\Controllers;

use App\Enums\Role;
use App\Models\Client;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class ClientController extends Controller
{
    private function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:160'],
            'contact_name' => ['nullable', 'string', 'max:120'],
            'contact_role' => ['nullable', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:40'],
            'address' => ['nullable', 'string', 'max:255'],
            'tin' => ['nullable', 'string', 'max:32'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function index(Request $request)
    {
        $trashed = $request->boolean('trashed');
        $term = $request->string('q')->trim()->toString();
        $clients = Client::query()
            ->when($trashed, fn ($q) => $q->onlyTrashed())
            ->when($term, fn ($q) => $q->where(fn ($w) => $w->where('name', 'like', "%{$term}%")->orWhere('contact_name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%")))
            ->withCount(['orders', 'orders as open_orders_count' => fn ($q) => $q->open()])
            ->withSum(['invoices as outstanding' => fn ($q) => $q->outstanding()], DB::raw('total - amount_paid'))
            ->orderBy($request->query('sort') === 'recent' ? 'created_at' : 'name', $request->query('sort') === 'recent' ? 'desc' : 'asc')
            ->paginate(15)->withQueryString();

        return view('clients.index', [
            'clients' => $clients,
            'canManage' => $request->user()->can('clients.manage'),
            'trashed' => $trashed,
        ]);
    }

    public function create()
    {
        return view('clients.form', ['client' => new Client]);
    }

    public function store(Request $request)
    {
        $client = Client::create($request->validate($this->rules()));

        return redirect()->route('clients.show', $client)->with('status', "{$client->name} added.");
    }

    public function show(Request $request, Client $client)
    {
        $user = $request->user();

        return view('clients.show', [
            'client' => $client,
            'orders' => $client->orders()->visibleTo($user)->with('invoice')->latest()->paginate(10),
            'invoices' => $user->can('invoices.view') ? $client->invoices()->visibleTo($user)->latest('issued_at')->limit(10)->get() : collect(),
            'portalUsers' => $client->users()->get(),
            'canManage' => $user->can('clients.manage'),
        ]);
    }

    public function edit(Client $client)
    {
        return view('clients.form', ['client' => $client]);
    }

    public function update(Request $request, Client $client)
    {
        $client->update($request->validate($this->rules()));

        return redirect()->route('clients.show', $client)->with('status', 'Client updated.');
    }

    public function destroy(Client $client)
    {
        $client->delete();

        return redirect()->route('clients.index')->with('status', "{$client->name} deleted.");
    }

    public function restore(Client $client)
    {
        $client->restore();

        return redirect()->route('clients.index', ['trashed' => 1])->with('status', "{$client->name} restored.");
    }

    /** Create a portal login for a client contact and email them a set-password link. */
    public function invite(Request $request, Client $client)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
        ]);
        $user = User::create($data + ['password' => Str::password(32), 'client_id' => $client->id]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->assignRole(Role::Client->value);
        Password::sendResetLink(['email' => $user->email]);

        return back()->with('status', "Portal access created for {$user->name}. A link to set their password was emailed.");
    }
}
