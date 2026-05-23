<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\SubscriptionStatusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class SubscriptionStatus extends Model
{
    /** @use HasFactory<SubscriptionStatusFactory> */
    use HasFactory;

    /**
     * Get the subscriptions associated with this status.
     *
     * @return HasMany<TenantSubscription, $this>
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(TenantSubscription::class, 'subscription_status_id');
    }
}
