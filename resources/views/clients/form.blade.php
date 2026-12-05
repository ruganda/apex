<x-app-layout :title="$client->exists ? 'Edit '.$client->name : 'Add client'" :crumbs="[['Clients', route('clients.index')], $client->exists ? $client->name : 'Add client']">
    <form method="post" action="{{ $client->exists ? route('clients.update', $client) : route('clients.store') }}">
        @csrf @if ($client->exists) @method('put') @endif
        <x-page-head :title="$client->exists ? $client->name : 'Add client'">
            <x-slot:actions><a href="{{ $client->exists ? route('clients.show', $client) : route('clients.index') }}" class="btn btn-ghost">Cancel</a><button class="btn btn-primary">Save client</button></x-slot:actions>
        </x-page-head>
        <div class="row"><div class="col-xl-9">
            <div class="field-section">
                <div class="about"><h3>Organisation</h3><p>Appears on invoices and receipts.</p></div>
                <div class="row g-3">
                    <div class="col-md-8"><x-input-label for="name" value="Name" /><x-text-input id="name" name="name" :value="old('name', $client->name)" required /><x-input-error :messages="$errors->get('name')" /></div>
                    <div class="col-md-4"><x-input-label for="tin" value="TIN" /><x-text-input id="tin" name="tin" :value="old('tin', $client->tin)" /></div>
                    <div class="col-12"><x-input-label for="address" value="Address" /><x-text-input id="address" name="address" :value="old('address', $client->address)" /></div>
                </div>
            </div>
            <div class="field-section">
                <div class="about"><h3>Main contact</h3><p>Who we call about orders and payments.</p></div>
                <div class="row g-3">
                    <div class="col-md-6"><x-input-label for="contact_name" value="Name" /><x-text-input id="contact_name" name="contact_name" :value="old('contact_name', $client->contact_name)" /></div>
                    <div class="col-md-6"><x-input-label for="contact_role" value="Role" /><x-text-input id="contact_role" name="contact_role" :value="old('contact_role', $client->contact_role)" /></div>
                    <div class="col-md-6"><x-input-label for="email" value="Email" /><x-text-input id="email" type="email" name="email" :value="old('email', $client->email)" /><x-input-error :messages="$errors->get('email')" /></div>
                    <div class="col-md-6"><x-input-label for="phone" value="Phone" /><x-text-input id="phone" name="phone" :value="old('phone', $client->phone)" /></div>
                </div>
            </div>
            <div class="field-section">
                <div class="about"><h3>Notes</h3><p>Internal only.</p></div>
                <textarea class="form-control" name="notes" rows="4" aria-label="Notes">{{ old('notes', $client->notes) }}</textarea>
            </div>
        </div></div>
    </form>
</x-app-layout>
