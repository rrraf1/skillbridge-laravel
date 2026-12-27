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
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissionsByRole = [
            'student' => [
                'take assessment',
                'view learning',
                'practice interview',
                'manage portfolio',
                'manage cv',
                'apply job',
                'submit tracer',
                'manage own profile',
            ],
            'school' => [
                'view school dashboard',
                'view tracer study',
                'export tracer',
                'manage own profile',
            ],
            'company' => [
                'manage job vacancy',
                'review applicant',
                'export applicants',
                'manage own profile',
            ],
            'admin' => [
                'view admin dashboard',
                'manage users',
                'manage roles',
                'manage master data',
                'export reports',
                'manage own profile',
            ],
        ];

        $allPermissions = collect($permissionsByRole)->flatten()->unique();

        foreach ($allPermissions as $permissionName) {
            Permission::firstOrCreate([
                'name' => $permissionName,
                'guard_name' => 'web',
            ]);
        }

        foreach ($permissionsByRole as $roleName => $permissions) {
            $role = Role::firstOrCreate([
                'name' => $roleName,
                'guard_name' => 'web',
            ]);

            $role->syncPermissions($permissions);
        }
    }
}