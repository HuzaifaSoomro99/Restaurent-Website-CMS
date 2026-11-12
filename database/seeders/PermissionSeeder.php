<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Dashboard
            'view_dashboard',

            // Website pages
            'view_pages',
            'create_pages',
            'edit_pages',
            'delete_pages',

            // Menu management
            'view_menus',
            'create_menus',
            'edit_menus',
            'delete_menus',

            // Gallery
            'view_gallery',
            'manage_gallery',

            // Reservations
            'view_reservations',
            'manage_reservations',

            // Contact messages
            'view_contacts',
            'manage_contacts',

            // Media
            'view_media',
            'manage_media',

            // Website settings
            'manage_settings',

            // User management
            'view_users',
            'manage_users',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        $admin = Role::findByName('Admin', 'web');
        $editor = Role::findByName('Editor', 'web');

        // Admin receives every permission.
        $admin->syncPermissions($permissions);

        // Editor receives content-management permissions only.
        $editor->syncPermissions([
            'view_dashboard',

            'view_pages',
            'create_pages',
            'edit_pages',

            'view_menus',
            'create_menus',
            'edit_menus',

            'view_gallery',
            'manage_gallery',

            'view_reservations',
            'manage_reservations',

            'view_contacts',
            'manage_contacts',

            'view_media',
            'manage_media',
        ]);

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }
}