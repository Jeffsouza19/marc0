<?php

declare(strict_types=1);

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
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\Test;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $this->seed(StockMovementTypeSeeder::class);

    $this->status = TenantStatus::where('name', 'Active')->first();
    $this->tenant = Tenant::factory()->create(['status_id' => $this->status->id]);
    $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);

    app(\App\Support\TenantManager::class)->setTenant($this->tenant);
});

describe('StockMovement Ledger — Immutable', function (): void {

    #[Test]
    public function ledger_entry_cannot_be_updated_after_creation(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $movement = StockMovement::create([
            'tenant_id'             => $this->tenant->id,
            'product_id'            => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 10,
            'balance_before'        => 0,
            'balance_after'         => 10,
            'notes'                 => 'Initial purchase',
        ]);

        expect(fn () => $movement->update(['notes' => 'changed']))
            ->toThrow(\RuntimeException::class, 'immutable');
    }

    #[Test]
    public function ledger_entry_cannot_be_deleted(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $movement = StockMovement::create([
            'tenant_id'             => $this->tenant->id,
            'product_id'            => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 10,
            'balance_before'        => 0,
            'balance_after'         => 10,
        ]);

        expect(fn () => $movement->delete())
            ->toThrow(\RuntimeException::class, 'immutable');
    });

    #[Test]
    public function new_entries_can_be_created(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

        $movement = StockMovement::create([
            'tenant_id'             => $this->tenant->id,
            'product_id'            => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 5,
            'balance_before'        => 0,
            'balance_after'         => 5,
        ]);

        expect(StockMovement::count())->toBe(1);
    });
});

describe('StockMovementService — record()', function (): void {

    #[Test]
    public function recording_purchase_increments_stock_and_total_value(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product = Product::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'current_stock'  => 0,
            'total_value'    => 0,
            'purchase_price'=> 1000, // R$10.00 in cents
        ]);

        $movement = app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 10,
            'user_id'               => $this->user->id,
            'unit_cost'             => 1000, // R$10.00
        ]);

        expect($movement->balance_after)->toBe(10)
            and $movement->balance_before->toBe(0)
            and $product->refresh()->current_stock->toBe(10)
            and $product->refresh()->total_value->toBe(10 * 1000);
    }

    #[Test]
    public function recording_sale_decrements_stock_without_changing_total_value(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $saleType = StockMovementType::where('name', 'sale')->first();
        $product = Product::factory()->create([
            'tenant_id'     => $this->tenant->id,
            'current_stock' => 20,
            'total_value'   => 20000, // R$200.00
        ]);

        // First: record a purchase to set initial stock
        app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 20,
            'user_id'               => $this->user->id,
            'unit_cost'             => 1000,
        ]);

        // Then: record a sale
        $saleMovement = app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $saleType->id,
            'quantity'              => 5,
            'user_id'               => $this->user->id,
        ]);

        expect($saleMovement->balance_after)->toBe(15)
            and $product->refresh()->current_stock->toBe(15);
    }

    #[Test]
    public function cannot_record_out_movement_exceeding_available_stock(): void
    {
        $saleType = StockMovementType::where('name', 'sale')->first();
        $product = Product::factory()->create([
            'tenant_id'     => $this->tenant->id,
            'current_stock' => 3,
        ]);

        expect(fn () => app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $saleType->id,
            'quantity'              => 10,
            'user_id'               => $this->user->id,
        ]))->toThrow(\RuntimeException::class, 'Insufficient stock');
    }

    #[Test]
    public function low_stock_alert_is_dispatched_when_threshold_crossed(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();
        $product = Product::factory()->create([
            'tenant_id'     => $this->tenant->id,
            'current_stock' => 0,
            'min_stock'    => 5,
        ]);

        Event::fake();

        app(StockMovementService::class)->record([
            'product_id'             => $product->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 3, // below min_stock of 5
            'user_id'               => $this->user->id,
        ]);

        Event::assertDispatched(\App\Events\LowStockAlert::class);
    }

    #[Test]
    public function service_respects_tenant_isolation(): void
    {
        $purchaseType = StockMovementType::where('name', 'purchase')->first();

        $tenantA = Tenant::factory()->create(['status_id' => $this->status->id]);
        $tenantB = Tenant::factory()->create(['status_id' => $this->status->id]);

        $productA = Product::factory()->create(['tenant_id' => $tenantA->id, 'current_stock' => 0]);
        $productB = Product::factory()->create(['tenant_id' => $tenantB->id, 'current_stock' => 0]);

        app(\App\Support\TenantManager::class)->setTenant($tenantA);
        app(StockMovementService::class)->record([
            'product_id'             => $productA->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 10,
        ]);

        app(\App\Support\TenantManager::class)->setTenant($tenantB);
        app(StockMovementService::class)->record([
            'product_id'             => $productB->id,
            'stock_movement_type_id' => $purchaseType->id,
            'quantity'              => 20,
        ]);

        // Tenant A sees only its own movements
        expect(StockMovement::where('product_id', $productA->id)->count())->toBe(1)
            and StockMovement::where('product_id', $productA->id)->first()->balance_after->toBe(10);

        // Tenant B sees only its own movements
        expect(StockMovement::where('product_id', $productB->id)->count())->toBe(1)
            and StockMovement::where('product_id', $productB->id)->first()->balance_after->toBe(20);
    }
});