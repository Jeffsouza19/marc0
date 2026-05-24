<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['tenant_id', 'status_id', 'check_number', 'bank_name', 'origin_client', 'amount', 'maturity_date'])]
class Check extends Model
{
    /** @use HasFactory<\Database\Factories\CheckFactory> */
    use HasFactory;
    use SoftDeletes;
    use BelongsToTenant;

    protected function casts(): array
    {
        return [
            'maturity_date' => 'date',
        ];
    }

    /**
     * @return BelongsTo<CheckStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(CheckStatus::class);
    }

    /**
     * @return HasMany<CheckHistory, $this>
     */
    public function histories(): HasMany
    {
        return $this->hasMany(CheckHistory::class);
    }

    protected static function booted()
    {
        static::updated(function (Check $check): void {
            if ($check->isDirty('status_id')) {
                CheckHistory::create([
                    'check_id'           => $check->id,
                    'previous_status_id' => $check->getOriginal('status_id'),
                    'new_status_id'      => $check->status_id,
                    'user_id'            => auth()->id() ?? User::first()->id ?? 1, // Fallback for tests
                    'description'        => 'Status changed automatically',
                ]);
            }
        });

        static::created(function (Check $check): void {
            CheckHistory::create([
                'check_id'           => $check->id,
                'previous_status_id' => null,
                'new_status_id'      => $check->status_id,
                'user_id'            => auth()->id() ?? User::first()->id ?? 1, // Fallback for tests
                'description'        => 'Check registered',
            ]);
        });
    }
}
