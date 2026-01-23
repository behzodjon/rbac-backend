<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // User management
            'view-users',
            'create-user',
            'edit-user',
            'delete-user',

            // Role management
            'view-roles',
            'create-role',
            'edit-role',
            'delete-role',

            // Permission management
            'view-permissions',

            // Menu access
            'access-dashboard',
            'access-user-management',
            'access-role-management',
            'access-settings',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $managerRole = Role::create(['name' => 'manager']);
        $managerRole->givePermissionTo([
            'view-users',
            'create-user',
            'edit-user',
            'view-roles',
            'view-permissions',
            'access-dashboard',
            'access-user-management',
        ]);

        $userRole = Role::create(['name' => 'user']);
        $userRole->givePermissionTo([
            'access-dashboard',
        ]);
    }
}
