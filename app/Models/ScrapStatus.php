<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'description', 'color'])]
class ScrapStatus extends Model
{
    public function scraps(): HasMany
    {
        return $this->hasMany(Scrap::class);
    }
}
