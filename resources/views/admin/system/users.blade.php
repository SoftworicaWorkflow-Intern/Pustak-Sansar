@extends('layouts.admin')
@section('title', 'Users & Roles')
@section('heading', 'Users & Roles Management')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 space-y-4">
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-slate-50 text-left text-xs uppercase text-slate-500 border-b">
                        <tr>
                            <th class="px-4 py-3">User</th>
                            <th class="px-4 py-3">Role</th>
                            <th class="px-4 py-3">Assign Role</th>
                            <th class="px-4 py-3">Reset Password</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        @foreach($users as $user)
                            <tr>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-brand-navy">{{ $user->name }}</div>
                                    <div class="text-xs text-slate-500">{{ $user->email }} • {{ $user->phone ?: '—' }}</div>
                                </td>
                                <td class="px-4 py-3 text-xs font-semibold">{{ $user->roles->pluck('name')->implode(', ') ?: 'Customer' }}</td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.users.role', $user) }}" method="POST" class="flex gap-1.5">
                                        @csrf @method('PATCH')
                                        <select name="role" class="rounded border-slate-300 text-xs">
                                            @foreach($roles as $role)
                                                <option value="{{ $role->name }}" @selected($user->hasRole($role->name))>{{ $role->name }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="rounded bg-brand-navy text-white px-2.5 py-1 text-xs">Save</button>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.users.password', $user) }}" method="POST" class="flex gap-1.5">
                                        @csrf @method('PATCH')
                                        <input type="password" name="password" minlength="8" required placeholder="New password" class="w-32 rounded border-slate-300 text-xs">
                                        <button type="submit" class="rounded bg-brand-red text-white px-2.5 py-1 text-xs">Set</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div>{{ $users->links() }}</div>
        </div>

        <form action="{{ route('admin.users.store') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3 h-fit">
            @csrf
            <h2 class="font-serif text-lg font-bold text-brand-navy">Add User / Admin</h2>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Full Name *</label>
                <input type="text" name="name" value="{{ old('name') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Email *</label>
                <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Phone</label>
                <input type="text" name="phone" value="{{ old('phone') }}" placeholder="98XXXXXXXX" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Role *</label>
                <select name="role" required class="w-full rounded-lg border-slate-300 text-sm">
                    @foreach($roles as $role)
                        <option value="{{ $role->name }}" @selected(old('role', 'Admin') === $role->name)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Password *</label>
                <input type="password" name="password" required minlength="8" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-600 mb-1">Confirm Password *</label>
                <input type="password" name="password_confirmation" required minlength="8" class="w-full rounded-lg border-slate-300 text-sm">
            </div>
            <button type="submit" class="btn-primary w-full text-xs">Create User</button>
        </form>
    </div>
@endsection
