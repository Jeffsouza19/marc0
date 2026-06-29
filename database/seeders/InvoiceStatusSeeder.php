<?php

declare(strict_types = 1);

namespace Database\Seeders;

use App\Models\InvoiceStatus;
use Illuminate\Database\Seeder;

class InvoiceStatusSeeder extends Seeder
{
    public function run(): void
    {
        $statuses = [
            ['name' => 'Draft',     'color' => '#6B7280'],
            ['name' => 'Issued',    'color' => '#10B981'],
            ['name' => 'Sent',      'color' => '#3B82F6'],
            ['name' => 'Paid',      'color' => '#059669'],
            ['name' => 'Cancelled',  'color' => '#EF4444'],
            ['name' => 'Denied',    'color' => '#DC2626'],
        ];

        foreach ($statuses as $status) {
            InvoiceStatus::firstOrCreate(['name' => $status['name']], ['color' => $status['color']]);
        }
    }
}
