<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AssignPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       
        Role::findByName('superadmin')->syncPermissions(Permission::all());
            Role::findByName('admin')->syncPermissions(Permission::all());
            Role::findByName('staff')->syncPermissions(Permission::whereIn('name', [
                'view service types',
                'view services',
                'view customers',
                'view customer data',
                'view sim cards',
                'view sim services',
                'transaction.show',
                'transaction.view',
                'transaction.timeline.view',
                'transaction.attempt.view',
                'transaction.manual_action.view',
                'transaction.manual_action.respond',
            ])->get());


    }
}
