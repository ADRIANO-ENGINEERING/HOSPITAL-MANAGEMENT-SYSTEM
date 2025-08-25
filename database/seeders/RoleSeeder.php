<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'Super Admin','slug' => 'super-admin'],
            ['name' => 'Doctor','slug' => 'doctor'],
            ['name' => 'Nurse','slug' => 'nurse'],
            ['name' => 'Receptionist','slug' => 'receptionist'],
            ['name' => 'Lab Technician','slug' => 'lab-technician'],
            ['name' => 'Finance Officer','slug' => 'finance'],
            ['name' => 'Pharmacist','slug' => 'pharmacist'],
            ['name' => 'Admin','slug' => 'admin'],
        ];

        foreach ($roles as $r) {
            Role::firstOrCreate(['slug' => $r['slug']], $r);
        }

        // Create Super Admin user if not exists
        $super = User::firstOrCreate(
            ['email' => 'super@hms.local'],
            [
                'name' => 'Super Admin',
                'password' => bcrypt('ChangeMe123'),
                'role_id' => Role::where('slug','super-admin')->first()->id
            ]
        );
    }
}
