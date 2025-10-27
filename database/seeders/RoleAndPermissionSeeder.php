<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            'student',
            'teacher',
            'admin',
        ];

        $permissions = [
            'index project',
            'create project',
            'show project',
            'edit project',
            'delete project',
            'index task',
            'create task',
            'show task',
            'edit task',
            'delete task',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm, 'guard_name' => 'web']);
        }

        $roleModels = [];
        foreach ($roles as $name) {
            $roleModels[$name] = Role::firstOrCreate(['name' => $name, 'guard_name' => 'web']);
        }

        $studentPerms = [
            'index project', 'create project', 'show project', 'edit project',
            'index task', 'create task', 'show task', 'edit task', 'delete task',
        ];
        $teacherPerms = $permissions; // all
        $adminPerms = $permissions; // all

        $roleModels['student']->syncPermissions($studentPerms);
        $roleModels['teacher']->syncPermissions($teacherPerms);
        $roleModels['admin']->syncPermissions($adminPerms);
    }
}
