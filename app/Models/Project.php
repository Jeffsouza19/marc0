<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property string $client_name
 * @property string|null $client_email
 * @property string|null $client_phone
 * @property int|null $kanban_stage_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
#[Fillable(['tenant_id', 'name', 'client_name', 'client_email', 'client_phone', 'kanban_stage_id'])]
class Project extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectFactory> */
    use HasFactory;
    use BelongsToTenant;
    use SoftDeletes;

    /**
     * Get the kanban stage associated with this project.
     *
     * @return BelongsTo<KanbanStage, $this>
     */
    public function kanbanStage(): BelongsTo
    {
        return $this->belongsTo(KanbanStage::class);
    }

    /**
     * Get the versions for this project.
     *
     * @return HasMany<ProjectVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(ProjectVersion::class);
    }

    /**
     * Get the approved version for this project.
     *
     * @return HasOne<ProjectVersion, $this>
     */
    public function approvedVersion(): HasOne
    {
        return $this->hasOne(ProjectVersion::class)->where('status', 'approved');
    }

    /**
     * Get the service orders for this project.
     *
     * @return HasMany<ServiceOrder, $this>
     */
    public function serviceOrders(): HasMany
    {
        return $this->hasMany(ServiceOrder::class);
    }

    /**
     * Get the sales for this project.
     *
     * @return HasMany<Sale, $this>
     */
    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    /**
     * Get the images for this project.
     *
     * @return HasMany<ProjectImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class);
    }
}
