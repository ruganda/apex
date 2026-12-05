<?php

namespace App\Models;

use App\Enums\InvoiceStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = ['number', 'order_id', 'client_id', 'issued_at', 'due_at', 'subtotal', 'vat_amount', 'total', 'amount_paid', 'status', 'notes', 'created_by'];

    protected function casts(): array
    {
        return [
            'status' => InvoiceStatus::class,
            'issued_at' => 'date',
            'due_at' => 'date',
            'subtotal' => 'integer',
            'vat_amount' => 'integer',
            'total' => 'integer',
            'amount_paid' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->orderBy('paid_at');
    }

    public function balance(): int
    {
        return max(0, $this->total - $this->amount_paid);
    }

    public function paidPercent(): int
    {
        return $this->total > 0 ? (int) round($this->amount_paid / $this->total * 100) : 0;
    }

    public function daysOverdue(): int
    {
        if ($this->balance() === 0 || $this->status === InvoiceStatus::Void || ! $this->due_at->isPast()) {
            return 0;
        }

        return (int) $this->due_at->diffInDays(now()->startOfDay());
    }

    public function isOverdue(): bool
    {
        return $this->daysOverdue() > 0;
    }

    /** Recalculate the cached amount_paid and status from payments. */
    public function refreshTotals(): void
    {
        if ($this->status === InvoiceStatus::Void) {
            return;
        }
        $paid = (int) $this->payments()->sum('amount');
        $this->forceFill([
            'amount_paid' => $paid,
            'status' => $paid <= 0 ? InvoiceStatus::Unpaid : ($paid >= $this->total ? InvoiceStatus::Paid : InvoiceStatus::Partial),
        ])->save();
    }

    public function scopeOutstanding(Builder $q): Builder
    {
        return $q->whereIn('status', [InvoiceStatus::Unpaid->value, InvoiceStatus::Partial->value]);
    }

    public function scopeOverdue(Builder $q): Builder
    {
        return $q->outstanding()->whereDate('due_at', '<', now()->toDateString());
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! filled($term)) {
            return $q;
        }
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($term)).'%';

        return $q->where(fn (Builder $w) => $w
            ->where('number', 'like', $like)
            ->orWhereHas('order', fn (Builder $o) => $o->where('number', 'like', $like))
            ->orWhereHas('client', fn (Builder $c) => $c->where('name', 'like', $like)));
    }

    public function scopeVisibleTo(Builder $q, User $user): Builder
    {
        if ($user->can(\App\Enums\Permission::PortalAccess->value)) {
            return $q->where('client_id', $user->client_id ?? 0);
        }
        if ($user->can(\App\Enums\Permission::OrdersViewAll->value)) {
            return $q;
        }

        return $q->whereHas('order', fn (Builder $o) => $o->visibleTo($user));
    }
}
