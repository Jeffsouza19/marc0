<?php

declare(strict_types = 1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ScrapStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Available',  'description' => 'Retalho disponível para venda ou uso', 'color' => '#10B981'],
            ['name' => 'Reserved',   'description' => 'Reservado para orçamento ou venda',   'color' => '#F59E0B'],
            ['name' => 'Sold',       'description' => 'Já vendido e entregue',               'color' => '#3B82F6'],
            ['name' => 'Discarded',  'description' => 'Descarte / perda irreversible',        'color' => '#EF4444'],
        ];

        foreach ($statuses as $status) {
            \App\Models\ScrapStatus::firstOrCreate(['name' => $status['name']], $status);
        }
    }
}
