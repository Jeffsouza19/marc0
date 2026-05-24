<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $tenant_id
 * @property int $project_id
 * @property int $project_version_id
 * @property int $status_id
 * @property int|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $scheduled_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
#[Fillable(['tenant_id', 'project_id', 'project_version_id', 'status_id', 'assigned_to', 'scheduled_at'])]
class ServiceOrder extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceOrderFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the project associated with this service order.
     *
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the project version associated with this service order.
     *
     * @return BelongsTo<ProjectVersion, $this>
     */
    public function projectVersion(): BelongsTo
    {
        return $this->belongsTo(ProjectVersion::class);
    }

    /**
     * Get the status associated with this service order.
     *
     * @return BelongsTo<OsStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(OsStatus::class, 'status_id');
    }

    /**
     * Get the user assigned to this service order.
     *
     * @return BelongsTo<User, $this>
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }
}
