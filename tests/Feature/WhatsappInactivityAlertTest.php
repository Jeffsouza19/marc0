<?php

declare(strict_types = 1);

use App\Models\Conversation;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('counts conversations unanswered for over 2 hours in the alert query', function (): void {
    $tenant = Tenant::factory()->create();

    // 1. Inactive conversation (unanswered, 3 hours ago)
    Conversation::factory()->create([
        'tenant_id'              => $tenant->id,
        'is_answered'            => false,
        'last_client_message_at' => now()->subHours(3),
    ]);

    // 2. Active conversation (unanswered, but only 1 hour ago)
    Conversation::factory()->create([
        'tenant_id'              => $tenant->id,
        'is_answered'            => false,
        'last_client_message_at' => now()->subHours(1),
    ]);

    // 3. Answered conversation (even if last client message was 5 hours ago)
    Conversation::factory()->create([
        'tenant_id'              => $tenant->id,
        'is_answered'            => true,
        'last_client_message_at' => now()->subHours(5),
    ]);

    expect(Conversation::inactive()->count())->toBe(1);
});

it('filters inactive sessions correctly', function (): void {
    $tenant = Tenant::factory()->create();

    $inactive = Conversation::factory()->create([
        'tenant_id'              => $tenant->id,
        'is_answered'            => false,
        'last_client_message_at' => now()->subHours(4),
    ]);

    $active = Conversation::factory()->create([
        'tenant_id'   => $tenant->id,
        'is_answered' => true,
    ]);

    $results = Conversation::inactive()->get();

    expect($results->count())->toBe(1)
        ->and($results->first()->id)->toBe($inactive->id);
});
