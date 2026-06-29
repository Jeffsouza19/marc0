<?php

declare(strict_types = 1);

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['tenant_id', 'name', 'description', 'color', 'entry_type'])]
class StockMovementType extends Model
{
    public function movements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
