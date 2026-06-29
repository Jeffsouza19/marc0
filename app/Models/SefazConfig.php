<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'environment', 'state', 'certificate_path', 'certificate_password', 'certificate_serial', 'access_key', 'is_active'])]
class SefazConfig extends Model
{
    /** @use HasFactory<\Database\Factories\SefazConfigFactory> */
    use HasFactory;
    use BelongsToTenant;

    public const ENVIRONMENT_HOMOLOGATION = 'homologacao';

    public const ENVIRONMENT_PRODUCTION = 'producao';

    public const ENVIRONMENTS = [
        self::ENVIRONMENT_HOMOLOGATION,
        self::ENVIRONMENT_PRODUCTION,
    ];

    /**
     * @return HasMany<SefazNfeProtocol, $this>
     */
    public function protocols(): HasMany
    {
        return $this->hasMany(SefazNfeProtocol::class, 'sefaz_config_id');
    }

    /**
     * Get the SEFAZ API endpoint for the configured environment.
     */
    public function getApiUrl(string $endpoint): string
    {
        $baseUrl = $this->environment === self::ENVIRONMENT_PRODUCTION
            ? 'https://www.nfe.fazenda.gov.br'
            : 'https://hom.nfe.fazenda.gov.br';

        return rtrim($baseUrl, '/') . '/' . ltrim($endpoint, '/');
    }

    /**
     * Check if this config is for production environment.
     */
    public function isProduction(): bool
    {
        return $this->environment === self::ENVIRONMENT_PRODUCTION;
    }

    /**
     * Get the UF (state) abbreviation.
     */
    public function getStateAttribute(): string
    {
        // Maps IBGE state codes to UF abbreviations if stored as code
        return $this->getRawOriginal('state') ?? '';
    }
}
