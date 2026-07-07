<?php

declare(strict_types = 1);

use App\Models\Product;
use App\Models\Sale;
use App\Models\StockMovement;
use App\Models\StockMovementType;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use App\Services\StockMovementService;
use Database\Seeders\StockMovementTypeSeeder;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $this->seed(StockMovementTypeSeeder::class);

    $this->status = TenantStatus::where('name', 'Active')->first();
    $this->tenant = Tenant::factory()->create(['status_id' => $this->status->id]);
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);

    app(App\Support\TenantManager::class)->setTenant($this->tenant);
});

describe('StockMovement Ledger — Immutable', function (): void {
    it('ledger entry cannot be updated after creation', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product      = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $movement = StockMovement::create([
            'tenant_id'              => $this->tenant->id,
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 10,
            'balance_before'         => 0,
            'balance_after'          => 10,
            'notes'                  => 'Initial purchase',
        ]);

        expect(fn () => $movement->update(['notes' => 'changed']))
            ->toThrow(RuntimeException::class, 'immutable');
    });

    it('ledger entry cannot be deleted', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product      = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $movement = StockMovement::create([
            'tenant_id'              => $this->tenant->id,
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 10,
            'balance_before'         => 0,
            'balance_after'          => 10,
        ]);

        expect(fn () => $movement->delete())
            ->toThrow(RuntimeException::class, 'immutable');
    });

    it('new entries can be created', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product      = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $movement = StockMovement::create([
            'tenant_id'              => $this->tenant->id,
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 5,
            'balance_before'         => 0,
            'balance_after'          => 5,
        ]);

        expect(StockMovement::count())->toBe(1);
    });
});

describe('StockMovementService — record()', function (): void {
    it('recording purchase increments stock and total value', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product      = Product::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'current_stock'  => 0,
            'total_value'    => 0,
            'purchase_price' => 1000, // R$10.00 in cents
        ]);

        $stockMovement = app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 10,
            'user_id'                => $this->user->id,
            'unit_cost'              => 1000, // R$10.00
        ]);

        if (expect($stockMovement->balance_after)->toBe(10) instanceof Pest\Mixins\Expectation && $stockMovement->balance_before->toBe(0) && $product->refresh()->current_stock->toBe(10)) {
            $product->refresh()->total_value->toBe(10 * 1000);
        }
    });

    it('recording sale decrements stock without changing total value', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $saleType     = StockMovementType::where('name', 'sale')->first();
        $product      = Product::factory()->create([
            'tenant_id'     => $this->tenant->id,
            'current_stock' => 20,
            'total_value'   => 20000, // R$200.00
        ]);

        // First: record a purchase to set initial stock
        app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 20,
            'user_id'                => $this->user->id,
            'unit_cost'              => 1000,
        ]);

        // Then: record a sale
        $stockMovement = app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $saleType->id,
            'quantity'               => 5,
            'user_id'                => $this->user->id,
        ]);

        if (expect($stockMovement->balance_after)->toBe(15) instanceof Pest\Mixins\Expectation) {
            $product->refresh()->current_stock->toBe(15);
        }
    });

    it('cannot record out movement exceeding available stock', function (): void {
        $saleType = StockMovementType::where('name', 'sale')->first();
        $product  = Product::factory()->create([
            'tenant_id'     => $this->tenant->id,
            'current_stock' => 3,
        ]);

        expect(fn () => app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $saleType->id,
            'quantity'               => 10,
            'user_id'                => $this->user->id,
        ]))->toThrow(RuntimeException::class, 'Insufficient stock');
    });

    it('low stock alert is dispatched when threshold crossed', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product      = Product::factory()->create([
            'tenant_id'     => $this->tenant->id,
            'current_stock' => 0,
            'min_stock'     => 5,
        ]);

        Event::fake();

        app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 3, // below min_stock of 5
            'user_id'                => $this->user->id,
        ]);

        Event::assertDispatched(App\Events\LowStockAlert::class);
    });

    it('service respects tenant isolation', function (): void {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();

        $tenantA = Tenant::factory()->create(['status_id' => $this->status->id]);
        $tenantB = Tenant::factory()->create(['status_id' => $this->status->id]);

        $productA = Product::factory()->create(['tenant_id' => $tenantA->id, 'current_stock' => 0]);
        $productB = Product::factory()->create(['tenant_id' => $tenantB->id, 'current_stock' => 0]);

        app(App\Support\TenantManager::class)->setTenant($tenantA);
        app(StockMovementService::class)->record([
            'product_id'             => $productA->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 10,
        ]);

        app(App\Support\TenantManager::class)->setTenant($tenantB);
        app(StockMovementService::class)->record([
            'product_id'             => $productB->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'               => 20,
        ]);

        // Tenant A sees only its own movements
        if (expect(StockMovement::where('product_id', $productA->id)->count())->toBe(1) instanceof Pest\Mixins\Expectation) {
            StockMovement::where('product_id', $productA->id)->first()->balance_after->toBe(10);
        }

        // Tenant B sees only its own movements
        if (expect(StockMovement::where('product_id', $productB->id)->count())->toBe(1) instanceof Pest\Mixins\Expectation) {
            StockMovement::where('product_id', $productB->id)->first()->balance_after->toBe(20);
        }
    });
});
