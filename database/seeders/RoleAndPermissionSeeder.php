<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            // Profils MD CONNECT
            'profiles.view-all',
            'profiles.view-assigned',
            'profiles.create',
            'profiles.edit',

            // Dossiers
            'cases.view-all',
            'cases.view-assigned',
            'cases.create',
            'cases.update-step',
            'cases.assign',

            // Documents
            'documents.view',
            'documents.upload',
            'documents.validate',
            'documents.reject',

            // Administration
            'users.manage',
            'services.manage',
            'reports.view',
            'audit-logs.view',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // 1. Super administrateur
        $superAdmin = Role::firstOrCreate(['name' => 'super-admin']);
        $superAdmin->syncPermissions(Permission::all());

        // 2. Administrateur
        $admin = Role::firstOrCreate(['name' => 'admin']);
        $admin->syncPermissions([
            'profiles.view-all', 'profiles.create', 'profiles.edit',
            'cases.view-all', 'cases.create', 'cases.update-step', 'cases.assign',
            'documents.view', 'documents.upload', 'documents.validate', 'documents.reject',
            'users.manage', 'services.manage', 'reports.view', 'audit-logs.view',
        ]);

        // 3. Responsable de service
        $manager = Role::firstOrCreate(['name' => 'responsable-service']);
        $manager->syncPermissions([
            'profiles.view-all', 'profiles.create', 'profiles.edit',
            'cases.view-all', 'cases.create', 'cases.update-step', 'cases.assign',
            'documents.view', 'documents.upload', 'documents.validate', 'documents.reject',
            'reports.view',
        ]);

        // 4. Agent (uniquement ses dossiers attribués)
        $agent = Role::firstOrCreate(['name' => 'agent']);
        $agent->syncPermissions([
            'profiles.view-assigned', 'profiles.create', 'profiles.edit',
            'cases.view-assigned', 'cases.update-step',
            'documents.view', 'documents.upload', 'documents.validate', 'documents.reject',
        ]);

        // 5. Client
        $client = Role::firstOrCreate(['name' => 'client']);
        $client->syncPermissions([
            'documents.upload',
        ]);
    }
}