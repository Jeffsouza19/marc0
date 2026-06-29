<?php

declare(strict_types = 1);

namespace App\Services;

use App\Events\LowStockAlert;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\StockMovementType;
use Illuminate\Support\Facades\DB;

class StockMovementService
{
    /**
     * Record a stock movement for a product, update the product's current_stock and total_value,
     * and dispatch a LowStockAlert if the threshold is crossed.
     *
     * @param  array<string, mixed>  $attributes
     * @throws \RuntimeException
     */
    public function record(array $attributes): StockMovement
    {
        return DB::transaction(function () use ($attributes): StockMovement {
            /** @var Product $product */
            $product = Product::query()
                ->where('id', $attributes['product_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $stockMovementType = StockMovementType::query()
                ->where('id', $attributes['stock_movement_type_id'])
                ->firstOrFail();

            $balanceBefore = (int) $product->current_stock;
            $quantity      = (int) $attributes['quantity'];

            // Adjust sign based on entry_type direction
            $signedQuantity = $stockMovementType->entry_type === 'OUT' ? -$quantity : $quantity;
            $balanceAfter   = $balanceBefore + $signedQuantity;

            if ($balanceAfter < 0) {
                throw new \RuntimeException(
                    sprintf('Insufficient stock for product %s. Current: %d, Requested OUT: %d', $product->id, $balanceBefore, $quantity)
                );
            }

            // Create the immutable ledger entry
            /** @var StockMovement $stockMovement */
            $stockMovement = StockMovement::query()->create([
                'tenant_id'              => $product->tenant_id,
                'product_id'             => $product->id,
                'stock_movement_type_id' => $stockMovementType->id,
                'user_id'                => $attributes['user_id'] ?? null,
                'sale_id'                => $attributes['sale_id'] ?? null,
                'quantity'               => $quantity,
                'balance_before'         => $balanceBefore,
                'balance_after'          => $balanceAfter,
                'reference_type'         => $attributes['reference_type'] ?? null,
                'reference_id'           => $attributes['reference_id'] ?? null,
                'notes'                  => $attributes['notes'] ?? null,
            ]);

            // Update product stock aggregates
            $product->current_stock = $balanceAfter;

            if ($signedQuantity > 0 && isset($attributes['unit_cost'])) {
                // Only update total_value when receiving stock (IN movements)
                $unitCost             = (int) $attributes['unit_cost'];
                $product->total_value = ($balanceAfter * $unitCost);
            }

            $product->save();

            // Dispatch alert if below minimum threshold
            if ($balanceAfter <= $product->min_stock) {
                LowStockAlert::dispatch($product, $balanceAfter, (int) $product->min_stock);
            }

            return $stockMovement;
        });
    }

    /**
     * Get the current stock balance for a product (last movement's balance_after).
     */
    public function getBalance(int $productId): int
    {
        return (int) StockMovement::query()
            ->where('product_id', $productId)
            ->orderByDesc('id')
            ->value('balance_after') ?? 0;
    }
}
