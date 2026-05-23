<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\TenantSubscriptionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'plan_id', 'subscription_status_id', 'starts_at', 'ends_at', 'trial_ends_at', 'asaas_subscription_id'])]
class TenantSubscription extends Model
{
    /** @use HasFactory<TenantSubscriptionFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'starts_at'     => 'date',
            'ends_at'       => 'date',
            'trial_ends_at' => 'date',
        ];
    }

    /**
     * Get the tenant that owns this subscription.
     *
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the plan for this subscription.
     *
     * @return BelongsTo<Plan, $this>
     */
    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Get the status of this subscription.
     *
     * @return BelongsTo<SubscriptionStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(SubscriptionStatus::class, 'subscription_status_id');
    }

    /**
     * Get the invoices for this subscription.
     *
     * @return HasMany<TenantInvoice, $this>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(TenantInvoice::class, 'tenant_subscription_id');
    }
}
