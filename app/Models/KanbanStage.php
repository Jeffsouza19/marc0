<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Database\Factories\KanbanStageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'color', 'order'])]
class KanbanStage extends Model
{
    /** @use HasFactory<KanbanStageFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the projects in this stage.
     *
     * @return HasMany<Project, $this>
     */
    public function projects(): HasMany
    {
        return $this->hasMany(Project::class);
    }
}
