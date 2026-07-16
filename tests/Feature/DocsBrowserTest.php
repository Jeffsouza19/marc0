<?php

declare(strict_types = 1);

use App\Livewire\Docs\DocsBrowser;
use App\Models\Tenant;
use App\Models\TenantStatus;
use App\Models\User;
use Database\Seeders\TenancyLookupSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;

uses(LazilyRefreshDatabase::class);

beforeEach(function (): void {
    $this->seed(TenancyLookupSeeder::class);
    $activeStatus = TenantStatus::where('name', 'Active')->first();

    $this->tenant = Tenant::create([
        'name'      => 'Acme Woodwork',
        'slug'      => 'acme',
        'cnpj'      => '12.345.678/0001-90',
        'email'     => 'acme@test.com',
        'phone'     => '1234567890',
        'status_id' => $activeStatus->id,
    ]);

    $this->user = User::factory()->create(['tenant_id' => $this->tenant->id]);
});

test('authenticated user can access the docs page and see the browser', function (): void {
    $this->actingAs($this->user);

    $response = $this->get('http://acme.localhost:8000/docs');

    $response->assertStatus(200);
    $response->assertSeeLivewire(DocsBrowser::class);
});

test('guest is redirected to login when visiting the docs page', function (): void {
    $response = $this->get('http://acme.localhost:8000/docs');

    $response->assertRedirect('http://acme.localhost:8000/login');
});

test('docs browser renders the first document by default and can switch documents', function (): void {
    $this->actingAs($this->user);

    $testable = Livewire::test(DocsBrowser::class);

    $testable->assertSee('Índice');

    $categories         = app(App\Support\DocsIndex::class)->categories();
    $secondCategorySlug = array_key_last($categories);
    $targetFile         = $categories[$secondCategorySlug]['files'][0]['slug'];

    $testable->call('select', $targetFile)
        ->assertSet('activeSlug', $targetFile);
});
