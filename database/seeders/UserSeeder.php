<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin User
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@digiyok.com'],
            [
                'name' => 'Super Admin',
                'username' => 'superadmin',
                'password' => Hash::make('password'),
                'is_active' => 1,
            ]
        );
        $superAdmin->assignRole('Super Admin');

        // Create Marketing User
        $marketing = User::firstOrCreate(
            ['email' => 'marketing@digiyok.com'],
            [
                'name' => 'Marketing Staff',
                'username' => 'marketing',
                'password' => Hash::make('password'),
                'is_active' => 1,
            ]
        );
        $marketing->assignRole('Marketing');

        // Create Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@digiyok.com'],
            [
                'name' => 'Website Admin',
                'username' => 'admin',
                'password' => Hash::make('password'),
                'is_active' => 1,
            ]
        );
        $admin->assignRole('Admin');

        $this->command->info('Users seeded successfully!');
    }
}
