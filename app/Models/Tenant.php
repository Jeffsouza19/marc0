<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'slug', 'cnpj', 'email', 'phone', 'logo_path', 'status_id'])]
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    /**
     * Get the status that the tenant belongs to.
     *
     * @return BelongsTo<TenantStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(TenantStatus::class, 'status_id');
    }

    /**
     * Get the users belonging to the tenant.
     *
     * @return HasMany<User, $this>
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Get the current active subscription for the tenant.
     *
     * @return HasOne<TenantSubscription, $this>
     */
    public function subscription(): HasOne
    {
        return $this->hasOne(TenantSubscription::class)->latestOfMany();
    }

    /**
     * Get all subscriptions for the tenant.
     *
     * @return HasMany<TenantSubscription, $this>
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(TenantSubscription::class);
    }

    /**
     * Get the invoices for the tenant.
     *
     * @return HasMany<TenantInvoice, $this>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(TenantInvoice::class);
    }
}
