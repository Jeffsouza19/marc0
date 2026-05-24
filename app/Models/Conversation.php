<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'tenant_id',
    'contact_name',
    'contact_phone',
    'last_client_message_at',
    'last_message_at',
    'is_answered',
])]
class Conversation extends Model
{
    /** @use HasFactory<\Database\Factories\ConversationFactory> */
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
            'last_client_message_at' => 'datetime',
            'last_message_at'        => 'datetime',
            'is_answered'            => 'boolean',
        ];
    }

    /**
     * Get the messages for this conversation.
     *
     * @return HasMany<Message, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Scope a query to only include inactive conversations (unanswered for > 2 hours).
     *
     * @param \Illuminate\Database\Eloquent\Builder<self> $builder
     * @return \Illuminate\Database\Eloquent\Builder<self>
     */
    public function scopeInactive(\Illuminate\Database\Eloquent\Builder $builder): \Illuminate\Database\Eloquent\Builder
    {
        return $builder->where('is_answered', false)
            ->where('last_client_message_at', '<=', now()->subHours(2));
    }
}
