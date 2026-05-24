<?php

declare(strict_types = 1);

namespace Database\Factories;

use App\Models\Installment;
use App\Models\Invoice;
use App\Models\InvoiceStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Invoice>
 */
class InvoiceFactory extends Factory
{
    protected $model = Invoice::class;

    public function definition(): array
    {
        return [
            'tenant_id'      => Tenant::factory(),
            'installment_id' => Installment::factory(),
            'status_id'      => InvoiceStatus::factory(),
            'amount'         => $this->faker->numberBetween(1000, 100000),
            'xml_path'       => null,
            'pdf_path'       => null,
        ];
    }
}
