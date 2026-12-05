<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = ['product_category_id', 'code', 'name', 'description', 'base_price', 'bench_hours', 'is_active'];

    protected function casts(): array
    {
        return ['bench_hours' => 'float', 'is_active' => 'boolean', 'base_price' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }

    /** Bill of materials */
    public function materials(): BelongsToMany
    {
        return $this->belongsToMany(Material::class)->withPivot('qty_per_unit');
    }
}
