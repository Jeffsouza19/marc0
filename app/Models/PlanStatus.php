<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\PlanStatusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class PlanStatus extends Model
{
    /** @use HasFactory<PlanStatusFactory> */
    use HasFactory;

    /**
     * Get the plans associated with this status.
     *
     * @return HasMany<Plan, $this>
     */
    public function plans(): HasMany
    {
        return $this->hasMany(Plan::class, 'plan_status_id');
    }
}
