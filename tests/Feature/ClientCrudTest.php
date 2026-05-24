<?php

declare(strict_types = 1);

use App\Livewire\Clients\ClientsManager;
use App\Models\Client;
use App\Models\Tenant;
use App\Models\User;
use App\Support\TenantManager;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

beforeEach(function (): void {
    $this->tenant = Tenant::factory()->create();
    $this->user   = User::factory()->create(['tenant_id' => $this->tenant->id]);

    // Set tenant context
    app(TenantManager::class)->setTenant($this->tenant);
});

it('can list clients', function (): void {
    Client::factory()->count(3)->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(ClientsManager::class)
        ->assertStatus(200)
        ->assertViewHas('clients', function ($clients): bool {
            return count($clients) === 3;
        });
});

it('can create a client with addresses', function (): void {
    $this->actingAs($this->user);

    Livewire::test(ClientsManager::class)
        ->set('name', 'John Client')
        ->set('phone', '999999999')
        ->set('cpf_cnpj', '12345678900')
        ->set('addresses.0.street', 'Test Street')
        ->set('addresses.0.number', '123')
        ->set('addresses.0.neighborhood', 'Test Neighborhood')
        ->set('addresses.0.city', 'Test City')
        ->set('addresses.0.state', 'TS')
        ->set('addresses.0.zip_code', '12345-678')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('clients', [
        'name'      => 'John Client',
        'tenant_id' => $this->tenant->id,
    ]);

    $client = Client::where('name', 'John Client')->first();

    $this->assertDatabaseHas('addresses', [
        'street' => 'Test Street',
    ]);

    $address = App\Models\Address::where('street', 'Test Street')->first();
    $this->assertDatabaseHas('addresses_clients', [
        'client_id'  => $client->id,
        'address_id' => $address->id,
        'number'     => '123',
    ]);
});

it('can update a client and its addresses', function (): void {
    $client  = Client::factory()->create(['tenant_id' => $this->tenant->id]);
    $address = App\Models\Address::factory()->create([
        'tenant_id'    => $this->tenant->id,
        'street'       => 'Old Street',
        'neighborhood' => 'Old',
        'city'         => 'Old City',
        'state'        => 'OL',
        'zip_code'     => '00000',
    ]);
    $client->addresses()->attach($address->id, ['number' => '1', 'complement' => 'Old Comp']);

    $this->actingAs($this->user);

    Livewire::test(ClientsManager::class)
        ->call('edit', $client->id)
        ->set('name', 'Updated Client')
        ->set('addresses.0.street', 'New Street')
        ->call('save')
        ->assertHasNoErrors();

    expect($client->refresh()->name)->toBe('Updated Client');
    expect($client->addresses->first()->street)->toBe('New Street');
});

it('can delete a client', function (): void {
    $client = Client::factory()->create(['tenant_id' => $this->tenant->id]);

    $this->actingAs($this->user);

    Livewire::test(ClientsManager::class)
        ->call('delete', $client->id);

    $this->assertSoftDeleted('clients', ['id' => $client->id]);
});
