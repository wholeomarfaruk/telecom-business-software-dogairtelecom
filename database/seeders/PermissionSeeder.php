<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            'superadmin',
            'admin',
            'staff',
        ];
        foreach ($roles as $role) {
            // Role::create(['name' => $role]);
            Role::updateOrCreate(['name' => $role]);
        }

        //permissions
        $permissions = [
            //user
            ['id' => 1, 'name' => 'user.show'],
            ['id' => 2, 'name' => 'user.view'],
            ['id' => 3, 'name' => 'user.create'],
            ['id' => 4, 'name' => 'user.edit'],
            ['id' => 5, 'name' => 'user.delete'],
            ['id' => 6, 'name' => 'user.role_assign'],
            ['id' => 7, 'name' => 'user.role_remove'],

            //permissions
            ['id' => 8, 'name' => 'permission.show'],
            ['id' => 9, 'name' => 'permission.view'],
            ['id' => 10, 'name' => 'permission.create'],
            ['id' => 11, 'name' => 'permission.edit'],
            ['id' => 12, 'name' => 'permission.delete'],

            //roles
            ['id' => 13, 'name' => 'role.view'],
            ['id' => 14, 'name' => 'role.create'],
            ['id' => 15, 'name' => 'role.edit'],
            ['id' => 16, 'name' => 'role.delete'],

            //panel
            ['id' => 17, 'name' => 'panel.show'],
            ['id' => 18, 'name' => 'panel.view'],

            //dashboard
            ['id' => 19, 'name' => 'dashboard.readonly'],
            ['id' => 20, 'name' => 'dashboard.view'],

            //UI components
            ['id' => 21, 'name' => 'ui.show'],
            ['id' => 22, 'name' => 'ui_components.view'],

            //customers
            ['id' => 23, 'name' => 'customer.show'],
            ['id' => 24, 'name' => 'customer.view'],
            ['id' => 25, 'name' => 'customer.create'],
            ['id' => 26, 'name' => 'customer.edit'],
            ['id' => 27, 'name' => 'customer.delete'],

            //customer data
            ['id' => 28, 'name' => 'customer_data.show'],
            ['id' => 29, 'name' => 'customer_data.view'],
            ['id' => 30, 'name' => 'customer_data.create'],
            ['id' => 31, 'name' => 'customer_data.edit'],
            ['id' => 32, 'name' => 'customer_data.delete'],

            //transactions
            ['id' => 33, 'name' => 'transaction.show'],
            ['id' => 34, 'name' => 'transaction.view'],
            ['id' => 35, 'name' => 'transaction.create'],
            ['id' => 36, 'name' => 'transaction.edit'],
            ['id' => 37, 'name' => 'transaction.delete'],
            ['id' => 38, 'name' => 'transaction.timeline.view'],
            ['id' => 39, 'name' => 'transaction.attempt.view'],
            ['id' => 40, 'name' => 'transaction.manual_action.view'],
            ['id' => 41, 'name' => 'transaction.manual_action.respond'],

        ];
        foreach ($permissions as $permission) {
            // Permission::create(['name' => $permission]);
            Permission::updateOrCreate(
                ['id' => $permission['id'] ?? null],
                ['name' => $permission['name'] ?? null]
            );
        }
      
    }
}
