<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndUsersSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'manage books',
            'manage catalog',
            'manage orders',
            'manage manuscripts',
            'manage cms',
            'manage users',
            'manage settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $editorRole = Role::firstOrCreate(['name' => 'Editor']);
        $customerRole = Role::firstOrCreate(['name' => 'Customer']);

        $adminRole->syncPermissions($permissions);
        $editorRole->syncPermissions(['manage books', 'manage catalog', 'manage manuscripts', 'manage cms']);

        $admin = User::firstOrCreate(
            ['email' => 'admin@pustaksansar.com.np'],
            [
                'name' => 'Pustak Sansar Admin',
                'phone' => '9851000001',
                'password' => Hash::make('Password@123'),
                'preferred_locale' => 'ne',
                'preferred_numerals' => 'ne',
                'email_verified_at' => now(),
            ]
        );
        $admin->syncRoles([$adminRole]);

        $editor = User::firstOrCreate(
            ['email' => 'editor@pustaksansar.com.np'],
            [
                'name' => 'Saraswati Adhikari (Editor)',
                'phone' => '9851000002',
                'password' => Hash::make('Password@123'),
                'preferred_locale' => 'ne',
                'preferred_numerals' => 'ne',
                'email_verified_at' => now(),
            ]
        );
        $editor->syncRoles([$editorRole]);

        $customer = User::firstOrCreate(
            ['email' => 'reader@pustaksansar.com.np'],
            [
                'name' => 'Aarav Sharma',
                'phone' => '9841234567',
                'password' => Hash::make('Password@123'),
                'preferred_locale' => 'ne',
                'preferred_numerals' => 'ne',
                'email_verified_at' => now(),
            ]
        );
        $customer->syncRoles([$customerRole]);
    }
}
