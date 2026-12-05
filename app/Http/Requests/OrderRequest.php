<?php

namespace App\Http\Requests;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $order = $this->route('order');

        return $order ? $this->user()->can('update', $order) : $this->user()->can('create', \App\Models\Order::class);
    }

    public function rules(): array
    {
        $isNew = ! $this->route('order');

        return [
            'client_id' => ['required', Rule::exists('clients', 'id')->whereNull('deleted_at')],
            'title' => ['required', 'string', 'max:160'],
            'sales_agent_id' => ['nullable', Rule::exists('model_has_roles', 'model_id')->where('role_id', \Spatie\Permission\Models\Role::findByName(Role::SalesManager->value)->id)],
            'due_date' => array_filter(['required', 'date', $isNew ? 'after:today' : null]),
            'site_address' => ['nullable', 'string', 'max:255'],
            'client_po' => ['nullable', 'string', 'max:64'],
            'specification' => ['nullable', 'string', 'max:5000'],
            'deposit_percent' => ['required', 'integer', 'between:0,100'],
            'balance_terms' => ['required', Rule::in(['On delivery', 'Net 30 after delivery', 'Net 60 after delivery'])],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['nullable', 'exists:products,id'],
            'items.*.description' => ['nullable', 'string', 'max:160', 'required_without:items.*.product_id'],
            'items.*.details' => ['nullable', 'string', 'max:255'],
            'items.*.qty' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'items.*.unit_price' => ['nullable', 'integer', 'min:0'],
            'items.*.bench_hours' => ['nullable', 'numeric', 'min:0', 'max:2000'],
            'override_capacity' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return ['items.*.description.required_without' => 'Pick a product or describe the custom item.'];
    }

    public function orderData(): array
    {
        $data = $this->safe()->except(['items', 'override_capacity']);
        // Sales managers always book under their own name; admins may book for an agent.
        if (! $this->user()->can('orders.view-all') || empty($data['sales_agent_id'])) {
            $data['sales_agent_id'] = $this->route('order')?->sales_agent_id ?? $this->user()->id;
        }

        return $data;
    }

    public function items(): array
    {
        return array_values($this->validated('items'));
    }
}
