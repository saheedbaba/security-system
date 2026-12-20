<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run()
{
    // Clear cache
    app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

    $super_admin = Role::create(['name' => 'super_admin']);
    $admin = Role::create(['name' => 'admin']);
    $hr_officer = Role::create(['name' => 'hr_officer']);
    $vetting_officer = Role::create(['name' => 'vetting_officer']);
    $operations_manager = Role::create(['name' => 'operations_manager']);
    $manager = Role::create(['name' => 'manager']);


        // (Optional) Permissions
        Permission::create(['name' => 'manage users']);
        Permission::create(['name' => 'manage guards']);
        Permission::create(['name' => 'manage clients']);
        Permission::create(['name' => 'manage deployments']);
        Permission::create(['name' => 'manage vetting']);
        Permission::create(['name' => 'manage fingerprint verification']);
        Permission::create(['name' => 'view reports']);
        Permission::create(['name' => 'manage roles']);
        Permission::create(['name' => 'manage permissions']);
        Permission::create(['name' => 'manage settings']);

        Permission::create(['name' => 'view vetting']);
        Permission::create(['name' => 'approval dashboard']);
        Permission::create(['name' => 'view approvals']);
        Permission::create(['name' => 'view deployments']);
        Permission::create(['name' => 'bulk assignment']);
        Permission::create(['name' => 'view coverDuties']);
        Permission::create(['name' => 'view headcount']);
        Permission::create(['name' => 'download headcount']);
        Permission::create(['name' => 'view deployment']);
        Permission::create(['name' => 'view activeDeployment']);
        Permission::create(['name' => 'create vetting']);
        Permission::create(['name' => 'store vetting']);
        Permission::create(['name' => 'view coverDuty']);
        Permission::create(['name' => 'store coverDuty']);
        Permission::create(['name' => 'view depoymentLetter']);
        Permission::create(['name' => 'create deployment']);
        Permission::create(['name' => 'store deployments']);
        Permission::create(['name' => 'reassign deployment']);
        Permission::create(['name' => 'store reassignDeployment']);
        Permission::create(['name' => 'mark inactive']);
        Permission::create(['name' => 'view deploymentHistory']);
        Permission::create(['name' => 'approve guard']);
        Permission::create(['name' => 'reject guard']);
        Permission::create(['name' => 'view guard']);
        Permission::create(['name' => 'submit guard']);
        Permission::create(['name' => 'end deployment']);
        Permission::create(['name' => 'view guards']);
        Permission::create(['name' => 'create guard']);
        Permission::create(['name' => 'store guard']);
        Permission::create(['name' => 'edit guard']);
        Permission::create(['name' => 'update guard']);
        Permission::create(['name' => 'delete guard']);
        Permission::create(['name' => 'manage client']);
        Permission::create(['name' => 'edit client']);
        Permission::create(['name' => 'update client']);
        Permission::create(['name' => 'manage clientSite']);
        Permission::create(['name' => 'view pendingResume']);
        Permission::create(['name' => 'mark resume']);
        Permission::create(['name' => 'mark abandon']);
        Permission::create(['name' => 'mark completed']);

        // Assign permissions
        $super_admin->givePermissionTo(Permission::all());}
}
