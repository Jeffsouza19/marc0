<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

/**
 * @property int $id
 * @property int $project_id
 * @property int $version_number
 * @property string|null $name
 * @property string $status
 * @property float $total_amount
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 */
#[Fillable(['project_id', 'version_number', 'name', 'status', 'total_amount'])]
class ProjectVersion extends Model
{
    /** @use HasFactory<\Database\Factories\ProjectVersionFactory> */
    use HasFactory;

    /**
     * Get the project associated with this version.
     *
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the items for this project version.
     *
     * @return HasMany<ProjectItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(ProjectItem::class);
    }

    /**
     * Get the images for this project version.
     *
     * @return HasMany<ProjectImage, $this>
     */
    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class);
    }

    /**
     * Clone this version with all its items.
     */
    public function clone(?string $name = null): self
    {
        return DB::transaction(function () use ($name) {
            $newVersion = $this->replicate();
            /** @var Project $project */
            $project = $this->project;
            /** @var int|null $maxVersion */
            $maxVersion        = $project->versions()->max('version_number');
            $nextVersionNumber = (int) ($maxVersion ?? 0) + 1;

            $newVersion->version_number = $nextVersionNumber;
            $newVersion->name           = $name ?? ('V' . $nextVersionNumber);
            $newVersion->status         = 'draft';
            $newVersion->save();

            foreach ($this->items as $item) {
                $newItem                     = $item->replicate();
                $newItem->project_version_id = $newVersion->id;
                $newItem->save();
            }

            foreach ($this->images as $image) {
                $newImage                     = $image->replicate();
                $newImage->project_version_id = $newVersion->id;
                $newImage->save();
            }

            return $newVersion;
        });
    }

    /**
     * Approve this version and block others.
     */
    public function approve(): void
    {
        DB::transaction(function (): void {
            /** @var Project $project */
            $project = $this->project;

            // Unapprove all other versions of the same project
            $project->versions()->update(['status' => 'draft']);

            $this->status = 'approved';
            $this->save();

            // Task 4.1.3: Automatically generate a Service Order
            $pendingOsStatus = OsStatus::where('tenant_id', $project->tenant_id)
                ->where('name', 'Pending')
                ->first();

            if ($pendingOsStatus) {
                ServiceOrder::create([
                    'tenant_id'          => $project->tenant_id,
                    'project_id'         => $this->project_id,
                    'project_version_id' => $this->id,
                    'status_id'          => $pendingOsStatus->id,
                ]);
            }

            // Task 4.2.1: Record the transaction (Sale)
            $sale = Sale::create([
                'tenant_id'          => $project->tenant_id,
                'project_id'         => $this->project_id,
                'project_version_id' => $this->id,
                'total_amount'       => $this->total_amount,
            ]);

            foreach ($this->items as $item) {
                SaleItem::create([
                    'sale_id'    => $sale->id,
                    'product_id' => $item->product_id,
                    'quantity'   => $item->quantity,
                    'unit_price' => $item->unit_price,
                    'subtotal'   => $item->subtotal,
                ]);
            }
        });
    }
}
