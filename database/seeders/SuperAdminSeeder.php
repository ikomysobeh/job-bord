<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@hireflow.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('password'),
                'account_type' => 'super_admin',
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('super_admin');
    }
}
