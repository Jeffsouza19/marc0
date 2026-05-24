<?php

declare(strict_types = 1);

namespace App\Models;

use App\Models\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['tenant_id', 'name', 'color'])]
class PayableStatus extends Model
{
    /** @use HasFactory<\Database\Factories\PayableStatusFactory> */
    use HasFactory;
    use BelongsToTenant;
}
