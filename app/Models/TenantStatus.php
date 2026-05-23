<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\TenantStatusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class TenantStatus extends Model
{
    /** @use HasFactory<TenantStatusFactory> */
    use HasFactory;

    /**
     * Get the tenants associated with this status.
     *
     * @return HasMany<Tenant, $this>
     */
    public function tenants(): HasMany
    {
        return $this->hasMany(Tenant::class, 'status_id');
    }
}
