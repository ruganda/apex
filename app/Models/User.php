<?php

namespace App\Models;

use App\Enums\OrderStage;
use App\Enums\Role;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'phone', 'job_title', 'team',
        'weekly_capacity_hours', 'client_id', 'is_active',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_seen_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function bookedOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'sales_agent_id');
    }

    public function craftOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'craftsman_id');
    }

    public function designOrders(): HasMany
    {
        return $this->hasMany(Order::class, 'designer_id');
    }

    public function workLogs(): HasMany
    {
        return $this->hasMany(WorkLog::class);
    }

    /** The user's single role (users hold exactly one role in this system). */
    public function role(): ?Role
    {
        $name = $this->getRoleNames()->first();

        return $name ? Role::from($name) : null;
    }

    public function isRole(Role ...$roles): bool
    {
        return $this->hasAnyRole(array_map(fn (Role $r) => $r->value, $roles));
    }

    public function isClient(): bool
    {
        return $this->isRole(Role::Client);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));

        return strtoupper(mb_substr($parts[0] ?? '', 0, 1).mb_substr(end($parts) ?: '', 0, 1));
    }

    public function firstName(): string
    {
        return explode(' ', $this->name)[0];
    }

    /** Where this user lands after signing in. */
    public function homeRoute(): string
    {
        return match ($this->role()) {
            Role::Client => 'portal.home',
            Role::Designer, Role::Craftsman => 'workshop.index',
            default => 'dashboard',
        };
    }

    public function scopeStaff(Builder $q): Builder
    {
        return $q->whereNull('client_id');
    }

    public function scopeWithRole(Builder $q, Role ...$roles): Builder
    {
        return $q->role(array_map(fn (Role $r) => $r->value, $roles));
    }

    /** Remaining estimated hours on this person's open bench work. */
    public function openBenchHours(): float
    {
        return (float) $this->craftOrders()
            ->whereIn('stage', array_map(fn ($s) => $s->value, OrderStage::open()))
            ->get()
            ->sum(fn (Order $o) => $o->remainingHours());
    }
}
