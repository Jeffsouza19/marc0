<?php

declare(strict_types = 1);

use App\Models\Check;
use App\Models\CheckStatus;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

use function Pest\Laravel\assertDatabaseHas;

uses(RefreshDatabase::class);

it('registers a check and creates initial tracking history', function (): void {
    $tenant       = Tenant::factory()->create();
    $user         = User::factory()->create(['tenant_id' => $tenant->id]);
    $statusInHand = CheckStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'In Hand']);

    $this->actingAs($user);

    $check = Check::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusInHand->id,
    ]);

    assertDatabaseHas('checks', [
        'id' => $check->id,
    ]);

    assertDatabaseHas('check_histories', [
        'check_id'           => $check->id,
        'new_status_id'      => $statusInHand->id,
        'previous_status_id' => null,
        'user_id'            => $user->id,
    ]);
});

it('adds a location history log entry when changing the check holder', function (): void {
    $tenant          = Tenant::factory()->create();
    $user            = User::factory()->create(['tenant_id' => $tenant->id]);
    $statusInHand    = CheckStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'In Hand']);
    $statusDeposited = CheckStatus::factory()->create(['tenant_id' => $tenant->id, 'name' => 'Deposited']);

    $this->actingAs($user);

    $check = Check::factory()->create([
        'tenant_id' => $tenant->id,
        'status_id' => $statusInHand->id,
    ]);

    // Change holder/status
    $check->update(['status_id' => $statusDeposited->id]);

    assertDatabaseHas('check_histories', [
        'check_id'           => $check->id,
        'new_status_id'      => $statusDeposited->id,
        'previous_status_id' => $statusInHand->id,
        'user_id'            => $user->id,
    ]);
});
