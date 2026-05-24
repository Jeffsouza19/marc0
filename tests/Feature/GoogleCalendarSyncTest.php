<?php

declare(strict_types = 1);

use App\Models\CalendarEvent;
use App\Models\CalendarEventType;
use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;

uses(RefreshDatabase::class);

it('triggers a calendar sync request when creating or updating an event', function (): void {
    Http::fake([
        'googleapis.com/calendar/v3/calendars/primary/events*' => Http::response(['status' => 'ok'], 200),
    ]);

    $tenant = Tenant::factory()->create();
    $type   = CalendarEventType::factory()->create(['tenant_id' => $tenant->id]);

    $event = CalendarEvent::factory()->create([
        'tenant_id'              => $tenant->id,
        'calendar_event_type_id' => $type->id,
        'title'                  => 'Test Event',
    ]);

    Http::assertSent(function (Illuminate\Http\Client\Request $request) use ($event): bool {
        return str_contains($request->url(), 'googleapis.com/calendar/v3/calendars/primary/events')
            && $request['summary'] === 'Test Event'
            && $request['description'] === $event->description;
    });
});

it('updates local database when receiving a google calendar webhook', function (): void {
    $tenant = Tenant::factory()->create(['slug' => 'test-webhook-tenant']);
    $event  = CalendarEvent::factory()->create([
        'tenant_id'       => $tenant->id,
        'google_event_id' => 'g-12345',
        'starts_at'       => now()->addDays(1),
        'ends_at'         => now()->addDays(1)->addHours(1),
    ]);

    $newStart = now()->addDays(2)->toIso8601String();
    $newEnd   = now()->addDays(2)->addHours(2)->toIso8601String();

    $response = $this->postJson("http://test-webhook-tenant.localhost/webhooks/google-calendar", [
        'id'    => 'g-12345',
        'start' => ['dateTime' => $newStart],
        'end'   => ['dateTime' => $newEnd],
    ]);

    $response->assertOk();

    $event->refresh();
    expect($event->starts_at->toIso8601String())->toBe($newStart)
        ->and($event->ends_at->toIso8601String())->toBe($newEnd);
});
