<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Database\Factories\ProductFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id',
    'slug',
    'brand',
    'purchase_price',
    'suggested_sale_price',
    'measurement_unit_id',
    'supplier_id',
    'min_stock',
    'current_stock',
    'total_value',
])]
class Product extends Model
{
    /** @use HasFactory<ProductFactory> */
    use HasFactory;
    use BelongsToTenant;
    use SoftDeletes;

    /**
     * Get the supplier associated with this product.
     *
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Get the measurement unit associated with this product.
     *
     * @return BelongsTo<MeasurementUnit, $this>
     */
    public function measurementUnit(): BelongsTo
    {
        return $this->belongsTo(MeasurementUnit::class);
    }

    /**
     * Get the stock movements for this product.
     *
     * @return HasMany<StockMovement, $this>
     */
    /*
    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
    */
}
