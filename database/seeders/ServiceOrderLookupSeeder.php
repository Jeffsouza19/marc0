<?php

declare(strict_types = 1);

namespace Database\Seeders;

use App\Models\OsStatus;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class ServiceOrderLookupSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tenants = Tenant::all();

        if ($tenants->isEmpty()) {
            return;
        }

        $statuses = [
            ['name' => 'Pending', 'color' => 'gray'],
            ['name' => 'Scheduled', 'color' => 'blue'],
            ['name' => 'In Progress', 'color' => 'yellow'],
            ['name' => 'Completed', 'color' => 'green'],
            ['name' => 'Cancelled', 'color' => 'red'],
        ];

        foreach ($tenants as $tenant) {
            foreach ($statuses as $status) {
                OsStatus::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'name' => $status['name']],
                    ['color' => $status['color']]
                );
            }
        }
    }
}
