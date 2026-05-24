<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'project_id', 'project_version_id', 'total_amount', 'user_id'])]
class Sale extends Model
{
    /** @use HasFactory<\Database\Factories\SaleFactory> */
    use HasFactory;
    use BelongsToTenant;

    /**
     * Get the user who made this sale.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the project associated with this sale.
     *
     * @return BelongsTo<Project, $this>
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the project version associated with this sale.
     *
     * @return BelongsTo<ProjectVersion, $this>
     */
    public function projectVersion(): BelongsTo
    {
        return $this->belongsTo(ProjectVersion::class);
    }

    /**
     * Get the items for this sale.
     *
     * @return HasMany<SaleItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    protected static function booted()
    {
        static::created(function (Sale $sale): void {
            if ($sale->user_id) {
                $statusPending = CommissionStatus::firstOrCreate(
                    ['tenant_id' => $sale->tenant_id, 'name' => 'Pending'],
                    ['color' => '#FCD34D']
                );

                // For example: 5% commission
                $percentage = 500; // 5.00%
                /** @var numeric $totalAmount */
                $totalAmount = $sale->total_amount;
                $amount      = (int) ($totalAmount * ($percentage / 10000) * 100); // total_amount is decimal, convert to cents

                Commission::create([
                    'tenant_id'  => $sale->tenant_id,
                    'user_id'    => $sale->user_id,
                    'sale_id'    => $sale->id,
                    'status_id'  => $statusPending->id,
                    'amount'     => $amount,
                    'percentage' => $percentage,
                ]);
            }
        });
    }
}
