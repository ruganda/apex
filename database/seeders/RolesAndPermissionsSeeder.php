<?php

namespace Database\Seeders;

use App\Enums\Permission;
use App\Enums\Role;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission as PermissionModel;
use Spatie\Permission\Models\Role as RoleModel;
use Spatie\Permission\PermissionRegistrar;

/** Idempotent: safe to re-run after changing Permission::matrix(). */
class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permission::cases() as $p) {
            PermissionModel::findOrCreate($p->value, 'web');
        }
        foreach (Permission::matrix() as $role => $perms) {
            RoleModel::findOrCreate($role, 'web')->syncPermissions(array_map(fn (Permission $p) => $p->value, $perms));
        }
        // Remove permissions that no longer exist in the enum.
        PermissionModel::whereNotIn('name', array_map(fn ($p) => $p->value, Permission::cases()))->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}
