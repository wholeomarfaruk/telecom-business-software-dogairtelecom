<?php

namespace Database\Seeders;

use App\Models\CategoryServiceType;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoryServiceTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // This seeder is intentionally left empty as the category-service type relationships are now managed through the service_type's category_id field.
        // If you need to seed specific relationships, you can do so here by creating entries in the category_service_types table.
        $array = [
            [
                'id' => 1,
                'category_id' => 1,
                'service_type_id' => 1,
            ],
            [
                'id' => 2,
                'category_id' => 2,
                'service_type_id' => 2,
            ],
        ];


        foreach ($array as $item) {
            CategoryServiceType::updateOrCreate(
                ['id' => $item['id']],
                $item
            );
        }
    }
}
