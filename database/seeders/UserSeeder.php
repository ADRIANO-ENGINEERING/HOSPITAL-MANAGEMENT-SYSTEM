<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create a Super Admin user if not exists
        $super = User::firstOrCreate(
            ['email' => 'super@hms.local'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('ChangeMe123')
            ]
        );

        // Assign the Super Admin role
        $superAdminRole = Role::where('slug', 'super-admin')->first();
        if ($superAdminRole) {
            $super->role_id = $superAdminRole->id;
            $super->save();
        }

        // Add other users if needed
    }
}
