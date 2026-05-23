<?php

declare(strict_types = 1);

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(TenancyLookupSeeder::class);

        $activeStatus = \App\Models\TenantStatus::where('name', 'Active')->first();

        if ($activeStatus) {
            $tenant = \App\Models\Tenant::create([
                'name'      => 'Marc0 Woodwork',
                'slug'      => 'marc0',
                'cnpj'      => '12.345.678/0001-90',
                'email'     => 'admin@marc0.com',
                'phone'     => '(11) 99999-9999',
                'status_id' => $activeStatus->id,
            ]);

            User::factory()->create([
                'tenant_id' => $tenant->id,
                'name'      => 'Jeff Owner',
                'email'     => 'jeff@marc0.com',
                'password'  => bcrypt('password'),
            ]);
        }
    }
}
