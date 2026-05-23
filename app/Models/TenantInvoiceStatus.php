<?php

declare(strict_types = 1);

namespace App\Models;

use Database\Factories\TenantInvoiceStatusFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name'])]
class TenantInvoiceStatus extends Model
{
    /** @use HasFactory<TenantInvoiceStatusFactory> */
    use HasFactory;

    /**
     * Get the invoices associated with this status.
     *
     * @return HasMany<TenantInvoice, $this>
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(TenantInvoice::class, 'invoice_status_id');
    }
}
