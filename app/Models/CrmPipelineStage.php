<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'color', 'order'])]
class CrmPipelineStage extends Model
{
    /** @use HasFactory<\Database\Factories\CrmPipelineStageFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the leads in this stage.
     *
     * @return HasMany<CrmLead, $this>
     */
    public function leads(): HasMany
    {
        return $this->hasMany(CrmLead::class, 'crm_pipeline_stage_id')->orderBy('updated_at', 'desc');
    }
}
