<?php

declare(strict_types=1);

use App\Models\Product;
use App\Models\Scrap;
use App\Models\ScrapStatus;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use App\Support\TenantManager;
use Database\Seeders\ScrapStatusSeeder;
use Database\Seeders\StockMovementTypeSeeder;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\Test;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $this->seed(ScrapStatusSeeder::class);
    $this->seed(StockMovementTypeSeeder::class);

    $this->status = TenantStatus::where('name', 'Active')->first();
    $this->tenant = Tenant::factory()->create(['status_id' => $this->status->id]);
    $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);
    $this->product = Product::factory()->create(['tenant_id' => $this->tenant->id]);

    app(TenantManager::class)->setTenant($this->tenant);
});

describe('Scrap Model — lifecycle', function (): void {

    #[Test]
    public function compute_area_returns_calculated_value_from_dimensions(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id' => $this->tenant->id,
            'product_id' => $this->product->id,
            'width'      => 100,
            'height'     => 200,
            'area'       => null,
        ]);

        // Area = 100 * 200 / 10000 = 2.0 m²
        expect((float) $scrap->computeArea())->toBe(2.0);
    });

    #[Test]
    public function compute_area_returns_existing_area_when_dimensions_missing(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id' => $this->tenant->id,
            'width'     => null,
            'height'    => null,
            'area'      => 1.5,
        ]);

        expect((float) $scrap->computeArea())->toBe(1.5);
    });

    #[Test]
    public function discard_sets_status_to_discarded_and_timestamp(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'scrap_status_id' => ScrapStatus::where('name', 'Available')->first()?->id,
        ]);

        $scrap->discard('Material danificado no corte');

        expect($scrap->refresh()->discarded_at)->not->toBeNull()
            and $scrap->scrapStatus->name->toBe('Discarded');
    });

    #[Test]
    public function reserve_changes_status_to_reserved(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'scrap_status_id' => ScrapStatus::where('name', 'Available')->first()?->id,
        ]);

        $scrap->reserve();

        expect($scrap->refresh()->scrapStatus->name)->toBe('Reserved');
    });

    #[Test]
    public function release_changes_status_to_available(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'scrap_status_id' => ScrapStatus::where('name', 'Reserved')->first()?->id,
        ]);

        $scrap->release();

        expect($scrap->refresh()->scrapStatus->name)->toBe('Available');
    });

    #[Test]
    public function scraps_are_soft_deleted(): void
    {
        $scrap = Scrap::factory()->create(['tenant_id' => $this->tenant->id]);
        $scrap->delete();

        expect(Scrap::withTrashed()->find($scrap->id)->trashed())->toBeTrue();
    });

    #[Test]
    public function scraps_respect_tenant_isolation(): void
    {
        $tenantB = Tenant::factory()->create(['status_id' => $this->status->id]);
        $productB = Product::factory()->create(['tenant_id' => $tenantB->id]);

        $scrapA = Scrap::factory()->create(['tenant_id' => $this->tenant->id, 'product_id' => $this->product->id]);
        $scrapB = Scrap::factory()->create(['tenant_id' => $tenantB->id, 'product_id' => $productB->id]);

        // Active tenant sees only own scraps
        expect(Scrap::count())->toBe(1)
            and Scrap::first()->id->toBe($scrapA->id);

        // Switch to tenant B — sees only own scraps
        app(TenantManager::class)->setTenant($tenantB);
        expect(Scrap::count())->toBe(1)
            and Scrap::first()->id->toBe($scrapB->id);
    });
});

describe('ScrapsManager Livewire Component', function (): void {

    #[Test]
    public function it_renders_and_shows_scraps_list(): void
    {
        Scrap::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

        Livewire::test(\App\Livewire\Scraps\ScrapsManager::class)
            ->assertSee('Disponíveis')
            ->assertSee('Reservados');
    }

    #[Test]
    public function it_can_create_a_new_scrap(): void
    {
        $availableStatus = ScrapStatus::where('name', 'Available')->first();

        Livewire::test(\App\Livewire\Scraps\ScrapsManager::class)
            ->set('materialDescription', 'Mármore Carrara Branco')
            ->set('width', 150)
            ->set('height', 100)
            ->set('thickness', 2)
            ->set('quantity', 1)
            ->set('salePrice', 250.00)
            ->set('scrapStatusId', $availableStatus->id)
            ->call('save')
            ->assertDispatched('saved');

        expect(Scrap::where('material_description', 'Mármore Carrara Branco')->exists())->toBeTrue();
    }

    #[Test]
    public function it_can_edit_an_existing_scrap(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id'             => $this->tenant->id,
            'material_description' => 'Granito Preto',
            'width'                => 100,
        ]);

        Livewire::test(\App\Livewire\Scraps\ScrapsManager::class)
            ->call('edit', $scrap->id)
            ->assertSet('editingId', $scrap->id)
            ->assertSet('materialDescription', 'Granito Preto')
            ->assertSet('width', 100.0);
    }

    #[Test]
    public function it_can_discard_a_scrap(): void
    {
        $scrap = Scrap::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'scrap_status_id' => ScrapStatus::where('name', 'Available')->first()?->id,
        ]);

        Livewire::test(\App\Livewire\Scraps\ScrapsManager::class)
            ->call('discard', $scrap->id)
            ->assertDispatched('scraps-updated');

        expect($scrap->refresh()->scrapStatus->name)->toBe('Discarded');
    }

    #[Test]
    public function it_filters_by_status(): void
    {
        $availableStatus = ScrapStatus::where('name', 'Available')->first();
        $reservedStatus = ScrapStatus::where('name', 'Reserved')->first();

        Scrap::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'scrap_status_id' => $availableStatus->id,
        ]);
        Scrap::factory()->create([
            'tenant_id'      => $this->tenant->id,
            'scrap_status_id' => $reservedStatus->id,
        ]);

        Livewire::test(\App\Livewire\Scraps\ScrapsManager::class)
            ->set('filterStatusId', $availableStatus->id)
            ->assertSee('Disponíveis');
    }

    #[Test]
    public function auto_computes_area_from_width_and_height(): void
    {
        $availableStatus = ScrapStatus::where('name', 'Available')->first();

        Livewire::test(\App\Livewire\Scraps\ScrapsManager::class)
            ->set('materialDescription', 'Test Material')
            ->set('width', 100)
            ->set('height', 200)
            ->set('scrapStatusId', $availableStatus->id)
            ->call('save');

        $scrap = Scrap::where('material_description', 'Test Material')->first();
        // Area = 100 * 200 / 10000 = 2.0
        expect((float) $scrap->area)->toBe(2.0);
    }
});