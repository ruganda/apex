<?php

namespace App\Policies;

use App\Enums\InvoiceStatus;
use App\Enums\Permission as P;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;

class InvoicePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(P::InvoicesView->value);
    }

    public function view(User $user, Invoice $invoice): bool
    {
        if ($user->can(P::PortalAccess->value)) {
            return $user->client_id !== null && $invoice->client_id === $user->client_id;
        }

        return $user->can(P::InvoicesView->value) && $user->can('view', $invoice->order);
    }

    public function create(User $user, ?Order $order = null): bool
    {
        if (! $user->can(P::InvoicesCreate->value)) {
            return false;
        }

        return $order === null || ($order->stage->value !== 'cancelled' && $order->invoice === null);
    }

    public function recordPayment(User $user, Invoice $invoice): bool
    {
        return $user->can(P::PaymentsRecord->value)
            && in_array($invoice->status, [InvoiceStatus::Unpaid, InvoiceStatus::Partial], true);
    }

    public function void(User $user, Invoice $invoice): bool
    {
        return $user->can(P::InvoicesCreate->value) && $invoice->amount_paid === 0 && $invoice->status !== InvoiceStatus::Void;
    }
}
