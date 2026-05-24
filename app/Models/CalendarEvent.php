<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'calendar_event_type_id',
    'title',
    'description',
    'starts_at',
    'ends_at',
    'google_event_id',
])]
class CalendarEvent extends Model
{
    /** @use HasFactory<\Database\Factories\CalendarEventFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at'   => 'datetime',
        ];
    }

    /**
     * Get the type associated with this event.
     *
     * @return BelongsTo<CalendarEventType, $this>
     */
    public function type(): BelongsTo
    {
        return $this->belongsTo(CalendarEventType::class, 'calendar_event_type_id');
    }

    protected static function booted(): void
    {
        static::saved(function (CalendarEvent $calendarEvent): void {
            app(\App\Services\GoogleCalendarService::class)->syncEvent($calendarEvent);
        });
    }
}
