<?php

declare(strict_types = 1);

namespace Database\Seeders;

use App\Models\KanbanStage;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class KanbanStageSeeder extends Seeder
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

        $stages = [
            ['name' => 'Measurement', 'color' => 'blue', 'order' => 1],
            ['name' => 'Drawing', 'color' => 'purple', 'order' => 2],
            ['name' => 'Presentation', 'color' => 'yellow', 'order' => 3],
            ['name' => 'Revision', 'color' => 'orange', 'order' => 4],
            ['name' => 'Approved', 'color' => 'green', 'order' => 5],
            ['name' => 'Canceled', 'color' => 'red', 'order' => 6],
        ];

        foreach ($tenants as $tenant) {
            foreach ($stages as $stage) {
                KanbanStage::updateOrCreate(
                    ['tenant_id' => $tenant->id, 'name' => $stage['name']],
                    ['color' => $stage['color'], 'order' => $stage['order']]
                );
            }
        }
    }
}
