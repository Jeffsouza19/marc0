<?php

declare(strict_types = 1);

namespace App\Models\Traits;

use App\Models\Scopes\TenantScope;
use App\Models\Tenant;
use App\Support\TenantManager;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

trait BelongsToTenant
{
    /**
     * Boot the BelongsToTenant trait.
     */
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope(new TenantScope());

        static::creating(function (\Illuminate\Database\Eloquent\Model $model): void {
            $tenantManager = app(TenantManager::class);

            if ($tenantManager->hasTenant() && ! $model->getAttribute('tenant_id')) {
                $model->setAttribute('tenant_id', $tenantManager->getTenantId());
            }
        });
    }

    /**
     * Get the tenant that owns this model.
     *
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
