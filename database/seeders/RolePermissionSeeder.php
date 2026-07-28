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

            // Incident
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

        $pjo = Role::firstOrCreate([
            'name' => 'PJO',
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

        // PJO
        $pjo->syncPermissions([
            'dashboard.view',

            'inspection.view',
            'inspection.approval',

            'observation.view',
            'observation.approval',

            'incident.view',

            'report.view',
            'report.export',
        ]);

        // Supervisor
        $supervisor->syncPermissions([
            'dashboard.view',

            'inspection.view',
            'inspection.edit',

            'observation.view',
            'observation.edit',
        ]);

        // Safety Officer
        $safetyOfficer->syncPermissions([
            'dashboard.view',

            'inspection.view',
            'inspection.create',
            'inspection.edit',
            'inspection.approval',

            'observation.view',
            'observation.create',
            'observation.edit',
            'observation.approval',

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