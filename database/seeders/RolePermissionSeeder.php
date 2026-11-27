<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $modules = ['user', 'berita', 'kategori','role', 'permission'];
        $actions = ['create', 'list', 'edit', 'delete'];
        $permissionNames = [];

        foreach ($modules as $module) {
            foreach ($actions as $action) {
                $permissionNames[] = "{$module}.{$action}";
            }
        }

        $permissionNames[] = 'user.assign-role';

        foreach ($permissionNames as $name) {
            Permission::findOrCreate($name, 'web');
        }

        $admin = Role::findOrCreate('Admin', 'web');
        $editor = Role::findOrCreate('Editor', 'web');
        $user = Role::findOrCreate('User', 'web');
        $role = Role::findOrCreate('Role', 'web');
        $permission = Role::findOrCreate('Permission', 'web');

        $admin->syncPermissions($permissionNames);
        $editor->syncPermissions([
            'berita.create',
            'berita.list',
            'berita.edit',
            'berita.delete',
            'kategori.create',
            'kategori.list',
            'kategori.edit',
            'kategori.delete',
            'role.create',
            'role.list',
            'role.edit',
            'role.delete',
            'permission.create',
            'permission.list',
            'permission.edit',
            'permission.delete',
        ]);
        $user->syncPermissions([]);
    }
}
