<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $project_version_id
 * @property int $product_id
 * @property float $quantity
 * @property float $unit_price
 * @property float $subtotal
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
#[Fillable(['project_version_id', 'product_id', 'quantity', 'unit_price', 'subtotal'])]
class ProjectItem extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectItemFactory> */
    use HasFactory;

    /**
     * Get the project version associated with this item.
     *
     * @return BelongsTo<ProjectVersion, $this>
     */
    public function projectVersion(): BelongsTo
    {
        return $this->belongsTo(ProjectVersion::class);
    }

    /**
     * Get the product associated with this item.
     *
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
