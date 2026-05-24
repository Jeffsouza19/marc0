<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['tenant_id', 'sale_id', 'status_id', 'original_installment_id', 'amount', 'due_date', 'paid_at', 'asaas_payment_id', 'asaas_payment_link'])]
class Installment extends Model
{
    /** @use HasFactory<\Database\Factories\InstallmentFactory> */
    use HasFactory;
    use SoftDeletes;
    use BelongsToTenant;

    protected function casts(): array
    {
        return [
            'due_date' => 'date',
            'paid_at'  => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Sale, $this>
     */
    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    /**
     * @return BelongsTo<InstallmentStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(InstallmentStatus::class);
    }

    /**
     * @return BelongsTo<Installment, $this>
     */
    public function originalInstallment(): BelongsTo
    {
        return $this->belongsTo(self::class, 'original_installment_id');
    }

    protected static function booted()
    {
        static::created(function (Installment $installment): void {
            app(\App\Services\AsaasService::class)->generatePaymentLink($installment);
        });

        static::updating(function (Installment $installment): void {
            $paidStatus = InstallmentStatus::where('name', 'Paid')->first();

            if ($paidStatus && $installment->getOriginal('status_id') === $paidStatus->id && $installment->isDirty(['amount', 'due_date', 'sale_id'])) {
                throw new \Exception("Cannot modify a paid installment.");
            }
        });

        static::updated(function (Installment $installment): void {
            $paidStatus = InstallmentStatus::where('name', 'Paid')->first();

            if ($paidStatus && $installment->isDirty('status_id') && $installment->status_id === $paidStatus->id) {
                app(\App\Services\InvoiceService::class)->issueForInstallment($installment);

                // Update commission status to 'Available for Pay'
                $availableStatus = CommissionStatus::firstOrCreate(
                    ['tenant_id' => $installment->tenant_id, 'name' => 'Available for Pay'],
                    ['color' => '#10B981']
                );
                Commission::where('sale_id', $installment->sale_id)->update(['status_id' => $availableStatus->id]);
            }
        });

        static::deleting(function (Installment $installment): void {
            $paidStatus = InstallmentStatus::where('name', 'Paid')->first();

            if ($paidStatus && $installment->status_id === $paidStatus->id) {
                throw new \Exception("Cannot delete a paid installment.");
            }
        });
    }
}
