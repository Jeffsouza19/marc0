<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

#[Fillable([
    'tenant_id',
    'product_id',
    'stock_movement_type_id',
    'user_id',
    'sale_id',
    'quantity',
    'balance_before',
    'balance_after',
    'reference_type',
    'reference_id',
    'notes',
])]
class StockMovement extends Model
{
    /** @use HasFactory<\Database\Factories\StockMovementFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Disable updating and deleting — this is an immutable ledger.
     */
    protected $guarded = [];

    public $timestamps = false;

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function stockMovementType(): BelongsTo
    {
        return $this->belongsTo(StockMovementType::class, 'stock_movement_type_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * Polymorphic reference to any model that generated this movement.
     */
    public function reference(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Scope: movements for a specific product.
     */
    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * Prevent any update attempt on an immutable ledger entry.
     *
     * @throws \RuntimeException
     */
    public function save(array $options = []): bool
    {
        if ($this->exists) {
            throw new \RuntimeException('StockMovement is immutable and cannot be updated after creation.');
        }

        return parent::save($options);
    }

    /**
     * Prevent any delete attempt on an immutable ledger entry.
     *
     * @throws \RuntimeException
     */
    public function delete(): ?bool
    {
        throw new \RuntimeException('StockMovement is immutable and cannot be deleted.');
    }
}
