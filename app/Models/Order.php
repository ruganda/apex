<?php

namespace App\Models;

use App\Enums\OrderStage;
use App\Enums\Permission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'number', 'client_id', 'sales_agent_id', 'designer_id', 'craftsman_id', 'title', 'stage',
        'due_date', 'production_start', 'production_end', 'site_address', 'client_po', 'specification',
        'deposit_percent', 'balance_terms', 'subtotal', 'vat_amount', 'total', 'bench_hours',
        'capacity_override_by', 'delivered_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'stage' => OrderStage::class,
            'due_date' => 'date',
            'production_start' => 'date',
            'production_end' => 'date',
            'delivered_at' => 'datetime',
            'cancelled_at' => 'datetime',
            'bench_hours' => 'float',
            'subtotal' => 'integer',
            'vat_amount' => 'integer',
            'total' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'number';
    }

    /* ---------- relations ---------- */

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    public function salesAgent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_agent_id');
    }

    public function designer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'designer_id');
    }

    public function craftsman(): BelongsTo
    {
        return $this->belongsTo(User::class, 'craftsman_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function revisions(): HasMany
    {
        return $this->hasMany(DesignRevision::class)->latest('id');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(OrderActivity::class)->latest('id');
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(MaterialReservation::class);
    }

    public function invoice(): HasOne
    {
        return $this->hasOne(Invoice::class)->ofMany(['id' => 'max'], fn ($q) => $q->where('status', '!=', 'void'));
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }

    /* ---------- scopes ---------- */

    /** Restrict a query to the orders this user may see. Mirrors OrderPolicy::view. */
    public function scopeVisibleTo(Builder $q, User $user): Builder
    {
        if ($user->can(Permission::OrdersViewAll->value)) {
            return $q;
        }
        if ($user->can(Permission::PortalAccess->value)) {
            return $q->where('client_id', $user->client_id ?? 0);
        }

        return $q->where(function (Builder $w) use ($user) {
            $w->whereRaw('1 = 0');
            if ($user->can(Permission::OrdersViewOwn->value)) {
                $w->orWhere('sales_agent_id', $user->id);
            }
            if ($user->can(Permission::OrdersViewAssigned->value)) {
                $w->orWhere('designer_id', $user->id)->orWhere('craftsman_id', $user->id);
            }
        });
    }

    public function scopeOpen(Builder $q): Builder
    {
        return $q->whereIn('stage', array_map(fn ($s) => $s->value, OrderStage::open()));
    }

    public function scopeSearch(Builder $q, ?string $term): Builder
    {
        if (! filled($term)) {
            return $q;
        }
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], trim($term)).'%';

        return $q->where(fn (Builder $w) => $w
            ->where('number', 'like', $like)
            ->orWhere('title', 'like', $like)
            ->orWhereHas('client', fn (Builder $c) => $c->where('name', 'like', $like)));
    }

    /* ---------- helpers ---------- */

    public function isAssignedTo(User $user): bool
    {
        return $this->designer_id === $user->id || $this->craftsman_id === $user->id;
    }

    public function loggedHours(): float
    {
        return (float) ($this->relationLoaded('workLogs') ? $this->workLogs->sum('hours') : $this->workLogs()->sum('hours'));
    }

    public function remainingHours(): float
    {
        if (! $this->stage->consumesCapacity()) {
            return 0.0;
        }

        return max(0, $this->bench_hours - $this->loggedHours());
    }

    public function progressPercent(): int
    {
        return $this->bench_hours > 0 ? (int) min(100, round($this->loggedHours() / $this->bench_hours * 100)) : 0;
    }

    public function isLate(): bool
    {
        return $this->stage->isOpen() && $this->due_date->isPast() && ! $this->due_date->isToday();
    }

    public function isDueSoon(): bool
    {
        return $this->stage->isOpen() && $this->due_date->lte(now()->addDays(4));
    }

    public function amountPaid(): int
    {
        return (int) ($this->invoice?->amount_paid ?? 0);
    }

    public function paidPercent(): int
    {
        return $this->total > 0 ? (int) round($this->amountPaid() / $this->total * 100) : 0;
    }

    public function approvedRevision(): ?DesignRevision
    {
        return $this->revisions->firstWhere('status', \App\Enums\RevisionStatus::Approved);
    }
}
