<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['check_id', 'previous_status_id', 'new_status_id', 'user_id', 'description'])]
class CheckHistory extends Model
{
    /** @use HasFactory<\Database\Factories\CheckHistoryFactory> */
    use HasFactory;

    /**
     * @return BelongsTo<Check, $this>
     */
    public function check(): BelongsTo
    {
        return $this->belongsTo(Check::class);
    }

    /**
     * @return BelongsTo<CheckStatus, $this>
     */
    public function previousStatus(): BelongsTo
    {
        return $this->belongsTo(CheckStatus::class, 'previous_status_id');
    }

    /**
     * @return BelongsTo<CheckStatus, $this>
     */
    public function newStatus(): BelongsTo
    {
        return $this->belongsTo(CheckStatus::class, 'new_status_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
