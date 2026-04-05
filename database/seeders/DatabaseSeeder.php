<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();
        $this->call([
            PermissionSeeder::class,
            PanelSeeder::class,
            AssignPermissionSeeder::class,
            CategorySeeder::class,
            ServiceTypeSeeder::class,
            CategoryServiceTypeSeeder::class,
            ServiceSeeder::class,
            CustomerDataSeeder::class,
            SimCardSeeder::class,
            SimServiceSeeder::class,
            CustomerSeeder::class,

        ]);

        $user = User::updateOrCreate([
            'email' => 'superadmin@gmail.com',
        ], [
            'name' => 'superadmin',
            'password' => 'password',
        ]);

        $user->assignRole('superadmin');
        $user->panels()->syncWithoutDetaching([1]);

    }
}
