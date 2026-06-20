<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Stores the XML authorization protocol returned by SEFAZ after
 * submitting an NF-e authorization request (evento: 110111).
 *
 * This protocol is required when generating the DANFE PDF.
 */
#[Fillable(['tenant_id', 'sefaz_config_id', 'invoice_id', 'nfe_key', 'nfe_number', 'protocol_number', 'authorization_date', 'protocol_xml', 'status'])]
class SefazNfeProtocol extends Model
{
    /** @use HasFactory<\Database\Factories\SefazNfeProtocolFactory> */
    use HasFactory;
    use BelongsToTenant;

    public const STATUS_AUTHORIZED   = 'authorized';
    public const STATUS_DENIED        = 'denied';
    public const STATUS_CANCELLED    = 'cancelled';

    /**
     * @return BelongsTo<SefazConfig, $this>
     */
    public function config(): BelongsTo
    {
        return $this->belongsTo(SefazConfig::class, 'sefaz_config_id');
    }

    /**
     * @return BelongsTo<Invoice, $this>
     */
    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    /**
     * Check if this protocol represents an authorized NF-e.
     */
    public function isAuthorized(): bool
    {
        return $this->status === self::STATUS_AUTHORIZED;
    }

    /**
     * Get the full path to the stored protocol XML.
     */
    public function getXmlPath(): string
    {
        return storage_path('app/' . ltrim($this->protocol_xml, '/'));
    }
}