<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'color'])]
class OsStatus extends Model
{
    /** @use HasFactory<\Database\Factories\OsStatusFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the service orders with this status.
     *
     * @return HasMany<ServiceOrder, $this>
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class, 'status_id');
    }
}
