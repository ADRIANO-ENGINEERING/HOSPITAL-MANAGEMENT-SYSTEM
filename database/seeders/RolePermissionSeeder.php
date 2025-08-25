<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Example: assign all permissions to Super Admin
        $superAdmin = Role::where('slug', 'super-admin')->first();
        if ($superAdmin) {
            $permissions = Permission::all();
            $superAdmin->permissions()->sync($permissions->pluck('id'));
        }

        // Assign specific permissions to other roles if needed
        $doctor = Role::where('slug', 'doctor')->first();
        if ($doctor) {
            $doctorPermissions = Permission::whereIn('slug', [
                'view-reports',
                // add other permissions for doctors
            ])->pluck('id');
            $doctor->permissions()->sync($doctorPermissions);
        }

        // repeat for other roles as needed
    }
}
