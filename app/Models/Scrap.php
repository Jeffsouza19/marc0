<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'tenant_id',
    'product_id',
    'sale_id',
    'project_id',
    'user_id',
    'scrap_status_id',
    'width',
    'height',
    'area',
    'thickness',
    'quantity',
    'unit_cost',
    'sale_price',
    'material_description',
    'notes',
    'discarded_at',
])]
class Scrap extends Model
{
    /** @use HasFactory<\Database\Factories\ScrapFactory> */
    use HasFactory;
    use BelongsToTenant;
    use SoftDeletes;

    protected $casts = [
        'width'        => 'decimal:2',
        'height'       => 'decimal:2',
        'area'         => 'decimal:4',
        'thickness'    => 'decimal:2',
        'unit_cost'    => 'decimal:2',
        'sale_price'   => 'decimal:2',
        'discarded_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scrapStatus(): BelongsTo
    {
        return $this->belongsTo(ScrapStatus::class, 'scrap_status_id');
    }

    /**
     * Compute area in m² from width/height (cm).
     */
    public function computeArea(): ?float
    {
        if ($this->width !== null && $this->height !== null) {
            return round(($this->width * $this->height) / 10_000, 4);
        }

        return $this->area;
    }

    /**
     * Mark as discarded — sets status to 'Discarded' + timestamp.
     */
    public function discard(?string $notes = null): void
    {
        $discardedStatus = ScrapStatus::where('name', 'Discarded')->first();

        $this->forceFill([
            'scrap_status_id' => $discardedStatus?->id,
            'discarded_at'    => now(),
            'notes'           => $notes ?? $this->notes,
        ])->save();
    }

    /**
     * Reserve scrap for a quotation / future sale.
     */
    public function reserve(int $quantity = 1): void
    {
        $reservedStatus = ScrapStatus::where('name', 'Reserved')->first();

        $this->forceFill(['scrap_status_id' => $reservedStatus?->id])->save();
    }

    /**
     * Release a reserved scrap back to available.
     */
    public function release(): void
    {
        $availableStatus = ScrapStatus::where('name', 'Available')->first();

        $this->forceFill(['scrap_status_id' => $availableStatus?->id])->save();
    }
}
