<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'id' => 1,
                'name' => 'Bkash',
                'slug' => 'bkash',
                'balance' => 0.00,
                'description' => 'Bkash mobile financial services',
                'is_active' => true,
                'is_balancable' => true,
                'logo' => 'images/bkashp.png',
            ],
            [
                'id' => 2,
                'name' => 'Nagad',
                'slug' => 'nagad',
                'balance' => 0.00,
                'description' => 'Nagad digital wallet services',
                'is_active' => true,
                'is_balancable' => true,
                'logo' => 'images/nagadp.png',
            ],
            // [
            //     'id' => 3,
            //     'name' => 'Grameenphone',
            //     'slug' => 'grameenphone',
            //     'balance' => 0.00,
            //     'description' => 'Grameenphone mobile services',
            //     'is_active' => true,
            //     'is_balancable' => true,
            //     'logo' => 'images/gp.png',
            // ],
            // [
            //     'id' => 4,
            //     'name' => 'Airtel',
            //     'slug' => 'airtel',
            //     'balance' => 0.00,
            //     'description' => 'Airtel mobile services',
            //     'is_active' => true,
            //     'is_balancable' => true,
            //     'logo' => 'images/airtel.png',
            // ],
            //  [
            //     'id' => 5,
            //     'name' => 'Robi',
            //     'slug' => 'robi',
            //     'balance' => 0.00,
            //     'description' => 'Robi mobile services',
            //     'is_active' => true,
            //     'is_balancable' => true,
            //     'logo' => 'images/robi.png',
            // ],
            //  [
            //     'id' => 6,
            //     'name' => 'Teletalk',
            //     'slug' => 'teletalk',
            //     'balance' => 0.00,
            //     'description' => 'Teletalk mobile services',
            //     'is_active' => true,
            //     'is_balancable' => true,
            //     'logo' => 'images/teletalk.png',
            // ],
            // [
            //     'id' => 7,
            //     'name' => 'Banglalink',
            //     'slug' => 'banglalink',
            //     'balance' => 0.00,
            //     'description' => 'Banglalink mobile services',
            //     'is_active' => true,
            //     'is_balancable' => true,
            //     'logo' => 'images/bl.png',
            // ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['id' => $category['id']],
                $category
            );
        }
    }
}
