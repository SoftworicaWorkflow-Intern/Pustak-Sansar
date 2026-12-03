<?php

use App\Models\User;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

Artisan::command('admin:create {email} {password} {--name=Pustak Sansar Admin}', function (string $email, string $password) {
    $role = Role::firstOrCreate(['name' => 'Admin']);
    $user = User::updateOrCreate(
        ['email' => strtolower(trim($email))],
        [
            'name' => $this->option('name'),
            'password' => Hash::make($password),
            'preferred_locale' => 'ne',
            'preferred_numerals' => 'ne',
            'email_verified_at' => now(),
        ]
    );
    $user->syncRoles([$role]);
    $this->info("Admin user ready: {$user->email}");
})->purpose('Create or update an Admin user with password');
