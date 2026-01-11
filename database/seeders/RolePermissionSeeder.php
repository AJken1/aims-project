<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run()
    {
        // Clear cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define inventory permissions
        $permissions = [
            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            'inventory.manage-stock',
            'reports.view',
            'reports.export',
            'users.manage',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $inventoryManager = Role::firstOrCreate(['name' => 'Inventory Manager']);
        $viewer = Role::firstOrCreate(['name' => 'Viewer']);
        $endUser = Role::firstOrCreate(['name' => 'End-User']);

        // Assign permissions to roles
        // Super Admin: All permissions
        $superAdmin->syncPermissions(Permission::all());

        // Inventory Manager: Full inventory access + view reports
        $inventoryManager->syncPermissions([
            'inventory.view',
            'inventory.create',
            'inventory.edit',
            'inventory.delete',
            'inventory.manage-stock',
            'reports.view',
        ]);

        // Viewer: Read-only access
        $viewer->syncPermissions([
            'inventory.view',
            'reports.view',
        ]);

        // End-User: View only (assigned items)
        $endUser->syncPermissions([
            'inventory.view',
        ]);
    }
}