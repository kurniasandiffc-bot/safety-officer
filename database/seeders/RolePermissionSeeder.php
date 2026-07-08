<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        /*
        |--------------------------------------------------------------------------
        | Permissions
        |--------------------------------------------------------------------------
        */

        $permissions = [

            // Dashboard
            'dashboard.view',

            // Department
            'department.view',
            'department.create',
            'department.edit',
            'department.delete',

            // Employee
            'employee.view',
            'employee.create',
            'employee.edit',
            'employee.delete',

            // User
            'user.view',
            'user.create',
            'user.edit',
            'user.delete',

            // Inspection
            'inspection.view',
            'inspection.create',
            'inspection.edit',
            'inspection.delete',
            'inspection.approval',

            // Observation
            'observation.view',
            'observation.create',
            'observation.edit',
            'observation.delete',
            'observation.approval',

            // Incident (Persiapan)
            'incident.view',
            'incident.create',
            'incident.edit',
            'incident.delete',

            // Report
            'report.view',
            'report.export',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web',
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | Roles
        |--------------------------------------------------------------------------
        */

        $administrator = Role::firstOrCreate([
            'name' => 'Administrator',
            'guard_name' => 'web',
        ]);

        $manager = Role::firstOrCreate([
            'name' => 'Manager',
            'guard_name' => 'web',
        ]);

        $supervisor = Role::firstOrCreate([
            'name' => 'Supervisor',
            'guard_name' => 'web',
        ]);

        $safetyOfficer = Role::firstOrCreate([
            'name' => 'Safety Officer',
            'guard_name' => 'web',
        ]);

        $employee = Role::firstOrCreate([
            'name' => 'Employee',
            'guard_name' => 'web',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Assign Permissions
        |--------------------------------------------------------------------------
        */

        // Administrator = Semua akses
        $administrator->syncPermissions(Permission::all());

        // Manager
        $manager->syncPermissions([
            'dashboard.view',
            'report.view',
            'report.export',
            'inspection.view',
            'observation.view',
            'incident.view',
        ]);

        // Supervisor
        $supervisor->syncPermissions([
            'dashboard.view',
            'inspection.view',
            'inspection.edit',
            'inspection.approval',
            'observation.view',
            'observation.edit',
            'observation.approval',
        ]);

        // Safety Officer
        $safetyOfficer->syncPermissions([
            'dashboard.view',

            'inspection.view',
            'inspection.create',
            'inspection.edit',

            'observation.view',
            'observation.create',
            'observation.edit',

            'incident.view',
            'incident.create',
            'incident.edit',
        ]);

        // Employee
        $employee->syncPermissions([
            'dashboard.view',
        ]);
    }
}
