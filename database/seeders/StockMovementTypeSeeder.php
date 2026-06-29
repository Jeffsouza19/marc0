<?php

declare(strict_types = 1);

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class StockMovementTypeSeeder extends Seeder
{
    public function run(): void
    {
        $types = [
            ['name' => 'purchase',    'description' => 'Entrada via compra / fornecedores', 'color' => '#10B981', 'entry_type' => 'IN'],
            ['name' => 'adjustment',  'description' => 'Ajuste de inventário manual',       'color' => '#F59E0B', 'entry_type' => 'IN'],
            ['name' => 'sale',        'description' => 'Saída via venda / orçamento',     'color' => '#3B82F6', 'entry_type' => 'OUT'],
            ['name' => 'scrap',       'description' => 'Descarte / perda de material',     'color' => '#EF4444', 'entry_type' => 'OUT'],
        ];

        foreach ($types as $type) {
            \App\Models\StockMovementType::firstOrCreate(['name' => $type['name']], $type);
        }
    }
}
