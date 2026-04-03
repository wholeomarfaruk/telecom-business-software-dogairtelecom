<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceType;

class ServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = [
            ['id' => 1, 'name' => 'Mobile Recharge', 'slug' => 'mobile-recharge', 'description' => 'Mobile recharge services', 'is_active' => true, 'sort_order' => 1],
            ['id' => 2, 'name' => 'Cashout', 'slug' => 'bkash-cashout', 'description' => 'Cashout services for bKash', 'is_active' => true, 'sort_order' => 1],

        ];

        foreach ($types as $type) {
            ServiceType::updateOrCreate(['id' => $type['id']], $type);
        }
    }
}
