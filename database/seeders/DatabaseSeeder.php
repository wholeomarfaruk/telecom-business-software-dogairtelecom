<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;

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
            CategoryServiceTypeSeeder::class,
            ServiceTypeSeeder::class,
            ServiceSeeder::class,
            CustomerDataSeeder::class,
            SimCardSeeder::class,
            SimServiceSeeder::class,
            CustomerSeeder::class,

        ]);
        // User::factory()->create([
        //     'name' => 'superadmin',
        //     'email' => 'superadmin@gmail.com',
        //     'password' => bcrypt('password'),
        // ]);
        // $user = User::find(1);
        // $user->assignRole('admin');
        // $user->panels()->attach(1);

    }
}
