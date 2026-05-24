<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['tenant_id', 'supplier_id', 'status_id', 'original_payable_id', 'description', 'amount', 'due_date', 'paid_at'])]
class AccountPayable extends Model
{
    /** @use HasFactory<\Database\Factories\AccountPayableFactory> */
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
     * @return BelongsTo<Supplier, $this>
     */
    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * @return BelongsTo<PayableStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(PayableStatus::class);
    }

    /**
     * @return BelongsTo<AccountPayable, $this>
     */
    public function originalPayable(): BelongsTo
    {
        return $this->belongsTo(self::class, 'original_payable_id');
    }

    protected static function booted()
    {
        static::updating(function (AccountPayable $accountPayable): void {
            $paidStatus = PayableStatus::where('name', 'Paid')->first();

            if ($paidStatus && $accountPayable->getOriginal('status_id') === $paidStatus->id && $accountPayable->isDirty(['amount', 'due_date', 'supplier_id'])) {
                throw new \Exception("Cannot modify a paid account payable.");
            }
        });

        static::deleting(function (AccountPayable $accountPayable): void {
            $paidStatus = PayableStatus::where('name', 'Paid')->first();

            if ($paidStatus && $accountPayable->status_id === $paidStatus->id) {
                throw new \Exception("Cannot delete a paid account payable.");
            }
        });
    }
}
