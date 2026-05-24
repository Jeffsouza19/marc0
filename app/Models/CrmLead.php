<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tenant_id',
    'client_id',
    'crm_pipeline_stage_id',
    'title',
    'description',
    'value',
])]
class CrmLead extends Model
{
    /** @use HasFactory<\Database\Factories\CrmLeadFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the client associated with the lead.
     *
     * @return BelongsTo<Client, $this>
     */
    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    /**
     * Get the stage the lead is currently in.
     *
     * @return BelongsTo<CrmPipelineStage, $this>
     */
    public function stage(): BelongsTo
    {
        return $this->belongsTo(CrmPipelineStage::class, 'crm_pipeline_stage_id');
    }
}
