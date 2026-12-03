<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

class SystemController extends Controller
{
    public function users()
    {
        $users = User::with('roles')->latest()->paginate(20);
        $roles = Role::all();

        return view('admin.system.users', compact('users', 'roles'));
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'role' => ['required', 'exists:roles,name'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => Hash::make($data['password']),
            'preferred_locale' => 'ne',
            'preferred_numerals' => 'ne',
            'email_verified_at' => now(),
        ]);

        $user->syncRoles([$data['role']]);
        ActivityLogger::log('user.created', "Created {$data['role']} user {$user->email}", $user);

        return back()->with('success', "User {$user->email} ({$data['role']}) created.");
    }

    public function updateUserRole(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(['role' => ['required', 'exists:roles,name']]);
        $user->syncRoles([$data['role']]);
        ActivityLogger::log('user.role_updated', "Updated {$user->email} role to {$data['role']}", $user);

        return back()->with('success', 'User role updated.');
    }

    public function updateUserPassword(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'password' => ['required', 'string', 'min:8', 'max:120'],
        ]);

        $user->update(['password' => Hash::make($data['password'])]);
        ActivityLogger::log('user.password_updated', "Reset password for {$user->email}", $user);

        return back()->with('success', "Password updated for {$user->email}.");
    }

    public function settings()
    {
        $settings = Setting::orderBy('group')->orderBy('key')->get();
        $logs = ActivityLog::with('user')->latest()->take(40)->get();

        return view('admin.system.settings', compact('settings', 'logs'));
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        foreach ($request->input('settings', []) as $key => $value) {
            Setting::setValue($key, $value);
        }

        Cache::flush();
        ActivityLogger::log('settings.updated', 'Updated site settings');

        return back()->with('success', 'Settings updated.');
    }

    public function updateOwnPassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $request->user()->update([
            'password' => Hash::make($data['password']),
        ]);

        ActivityLogger::log('user.own_password_updated', "Admin {$request->user()->email} changed their password", $request->user());

        return back()->with('success', 'Your admin password has been changed.');
    }
}
