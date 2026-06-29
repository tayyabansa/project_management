<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('slug', 'admin')->first();
        $devRole = Role::where('slug', 'developer')->first();
        $clientRole = Role::where('slug', 'client')->first();

        // Admin User
        User::updateOrCreate(
            ['email' => 'admin@leavecode.com'],
            [
                'name' => 'LeaveCode Admin',
                'password' => Hash::make('password'),
                'role_id' => $adminRole->id,
            ]
        );

        // Developer User
        User::updateOrCreate(
            ['email' => 'dev@leavecode.com'],
            [
                'name' => 'Alpha Developer',
                'password' => Hash::make('password'),
                'role_id' => $devRole->id,
            ]
        );

        // Client User
        User::updateOrCreate(
            ['email' => 'client@leavecode.com'],
            [
                'name' => 'Nexus Client',
                'password' => Hash::make('password'),
                'role_id' => $clientRole->id,
            ]
        );
    }
}
