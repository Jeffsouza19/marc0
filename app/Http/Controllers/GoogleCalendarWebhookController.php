<?php

declare(strict_types = 1);

namespace App\Http\Controllers;

use App\Models\CalendarEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GoogleCalendarWebhookController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        // Incoming Google Calendar webhook mock
        $googleEventId = $request->input('id');
        $start         = $request->input('start.dateTime');
        $end           = $request->input('end.dateTime');

        if ($googleEventId && $start && $end) {
            CalendarEvent::where('google_event_id', $googleEventId)->update([
                'starts_at' => $start,
                'ends_at'   => $end,
            ]);
        }

        return response()->json(['status' => 'ok']);
    }
}
