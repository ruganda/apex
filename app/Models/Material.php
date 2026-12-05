<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    use HasFactory;

    protected $fillable = ['sku', 'name', 'unit', 'stock_qty', 'reserved_qty', 'reorder_level', 'unit_cost'];

    protected function casts(): array
    {
        return ['stock_qty' => 'float', 'reserved_qty' => 'float', 'reorder_level' => 'float'];
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class)->withPivot('qty_per_unit');
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(MaterialReservation::class);
    }

    public function freeQty(): float
    {
        return max(0, $this->stock_qty - $this->reserved_qty);
    }

    public function isLow(): bool
    {
        return $this->freeQty() <= $this->reorder_level;
    }
}
