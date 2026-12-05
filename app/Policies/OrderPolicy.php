<?php

namespace App\Policies;

use App\Enums\OrderStage;
use App\Enums\Permission as P;
use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->canAny([P::OrdersViewAll->value, P::OrdersViewOwn->value, P::OrdersViewAssigned->value]);
    }

    public function view(User $user, Order $order): bool
    {
        return match (true) {
            $user->can(P::OrdersViewAll->value) => true,
            $user->can(P::OrdersViewOwn->value) && $order->sales_agent_id === $user->id => true,
            $user->can(P::OrdersViewAssigned->value) && $order->isAssignedTo($user) => true,
            default => false,
        };
    }

    /** Client portal view of their own order. */
    public function viewAsClient(User $user, Order $order): bool
    {
        return $user->can(P::PortalAccess->value) && $user->client_id !== null && $order->client_id === $user->client_id;
    }

    /** Prices, balances and payments. Workshop staff see the job, not the money. */
    public function viewFinancials(User $user, Order $order): bool
    {
        return $this->view($user, $order) && $user->canAny([P::InvoicesView->value, P::OrdersCreate->value]);
    }

    public function create(User $user): bool
    {
        return $user->can(P::OrdersCreate->value);
    }

    public function update(User $user, Order $order): bool
    {
        if (! $order->stage->isOpen() || ! $user->can(P::OrdersUpdate->value)) {
            return false;
        }

        return $user->can(P::OrdersViewAll->value) || $order->sales_agent_id === $user->id;
    }

    public function cancel(User $user, Order $order): bool
    {
        return $order->stage->isOpen() && $order->stage !== OrderStage::Ready && $user->can(P::OrdersCancel->value);
    }

    public function allocate(User $user, Order $order): bool
    {
        return $order->stage->isOpen() && $user->can(P::ProductionAllocate->value);
    }

    public function overrideCapacity(User $user): bool
    {
        return $user->can(P::OrdersOverrideCapacity->value);
    }

    public function uploadDesign(User $user, Order $order): bool
    {
        if (! $order->stage->isOpen() || ! $user->can(P::DesignsUpload->value)) {
            return false;
        }

        return $user->can(P::OrdersViewAll->value) || $order->designer_id === $user->id;
    }

    public function logHours(User $user, Order $order): bool
    {
        return $user->can(P::ProductionLogHours->value)
            && $order->craftsman_id === $user->id
            && in_array($order->stage, [OrderStage::DesignApproved, OrderStage::InProduction, OrderStage::QualityCheck], true);
    }

    public function comment(User $user, Order $order): bool
    {
        return $this->view($user, $order);
    }

    public function moveStage(User $user, Order $order, OrderStage $to): bool
    {
        return in_array($to, $this->transitionsFor($user, $order), true);
    }

    /**
     * Which stages this user may move the order to.
     *
     * @return array<int, OrderStage>
     */
    public function transitionsFor(User $user, Order $order): array
    {
        $from = $order->stage;
        if (! $from->isOpen() || ! $this->view($user, $order)) {
            return [];
        }

        // Operations (admin) can correct the stage in either direction.
        if ($user->can(P::ProductionAllocate->value) && $user->can(P::ProductionUpdateStage->value)) {
            return array_values(array_filter(OrderStage::pipeline(), fn ($s) => $s !== $from));
        }

        $allowed = [];
        if ($user->can(P::ProductionUpdateStage->value)) {
            if ($order->designer_id === $user->id && $from === OrderStage::Design) {
                $allowed[] = OrderStage::DesignApproved;
            }
            if ($order->craftsman_id === $user->id) {
                $allowed = array_merge($allowed, match ($from) {
                    OrderStage::DesignApproved => [OrderStage::InProduction],
                    OrderStage::InProduction => [OrderStage::QualityCheck],
                    OrderStage::QualityCheck => [OrderStage::Ready, OrderStage::InProduction],
                    default => [],
                });
            }
        }
        // The sales agent who owns the order confirms the hand-over.
        if ($from === OrderStage::Ready && $user->can(P::OrdersUpdate->value) && $order->sales_agent_id === $user->id) {
            $allowed[] = OrderStage::Delivered;
        }

        return $allowed;
    }
}
