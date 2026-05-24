<?php

declare(strict_types = 1);

namespace App\Services;

use App\Models\CalendarEvent;
use Illuminate\Support\Facades\Http;

class GoogleCalendarService
{
    public function syncEvent(CalendarEvent $calendarEvent): void
    {
        // Mock behavior: call out to google calendar API
        // In real life, we would use $event->tenant->users->first()->google_access_token etc.
        Http::post('https://www.googleapis.com/calendar/v3/calendars/primary/events', [
            'summary'     => $calendarEvent->title,
            'description' => $calendarEvent->description,
            'start'       => ['dateTime' => (new \Illuminate\Support\Carbon($calendarEvent->starts_at))->toIso8601String()],
            'end'         => ['dateTime' => (new \Illuminate\Support\Carbon($calendarEvent->ends_at))->toIso8601String()],
        ]);
    }
}
