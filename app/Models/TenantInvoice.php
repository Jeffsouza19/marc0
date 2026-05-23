<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\TenantInvoiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'tenant_subscription_id', 'amount', 'due_date', 'paid_at', 'invoice_status_id', 'payment_link', 'asaas_payment_id'])]
class TenantInvoice extends Model
{
    /** @use HasFactory<TenantInvoiceFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'amount'   => 'decimal:2',
            'due_date' => 'date',
            'paid_at'  => 'datetime',
        ];
    }

    /**
     * Get the tenant that owns this invoice.
     *
     * @return BelongsTo<Tenant, $this>
     */
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    /**
     * Get the subscription this invoice is for.
     *
     * @return BelongsTo<TenantSubscription, $this>
     */
    public function subscription(): BelongsTo
    {
        return $this->belongsTo(TenantSubscription::class, 'tenant_subscription_id');
    }

    /**
     * Get the status of this invoice.
     *
     * @return BelongsTo<TenantInvoiceStatus, $this>
     */
    public function status(): BelongsTo
    {
        return $this->belongsTo(TenantInvoiceStatus::class, 'invoice_status_id');
    }
}
