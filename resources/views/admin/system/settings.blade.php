@extends('layouts.admin')
@section('title', 'Settings & Activity Log')
@section('heading', 'Site Settings & Activity Log')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="space-y-6">
            <!-- Change Admin Password Section -->
            <form action="{{ route('admin.settings.password') }}" method="POST"
                  x-data="{ showCurrent: false, showNew: false, showConfirm: false }"
                  class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
                @csrf
                @method('PATCH')
                <div class="border-b border-slate-100 pb-2">
                    <h2 class="font-serif font-bold text-brand-navy">Change Password</h2>
                    <p class="text-xs text-slate-500">Update password for {{ auth()->user()?->email }}</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1">Current Password *</label>
                    <div class="relative">
                        <input :type="showCurrent ? 'text' : 'password'" name="current_password" required autocomplete="current-password" class="w-full rounded-lg border-slate-300 pr-10 text-sm">
                        <button type="button" @click="showCurrent = !showCurrent"
                                :aria-label="showCurrent ? 'Hide current password' : 'Show current password'"
                                class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-brand-navy">
                            <svg x-show="!showCurrent" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                            <svg x-show="showCurrent" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                        </button>
                    </div>
                    @error('current_password') <p class="text-xs text-brand-red mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">New Password *</label>
                        <div class="relative">
                            <input :type="showNew ? 'text' : 'password'" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-lg border-slate-300 pr-10 text-sm">
                            <button type="button" @click="showNew = !showNew"
                                    :aria-label="showNew ? 'Hide new password' : 'Show new password'"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-brand-navy">
                                <svg x-show="!showNew" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showNew" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                        @error('password') <p class="text-xs text-brand-red mt-1">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Confirm New Password *</label>
                        <div class="relative">
                            <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" required minlength="8" autocomplete="new-password" class="w-full rounded-lg border-slate-300 pr-10 text-sm">
                            <button type="button" @click="showConfirm = !showConfirm"
                                    :aria-label="showConfirm ? 'Hide confirm password' : 'Show confirm password'"
                                    class="absolute inset-y-0 right-0 flex items-center px-3 text-slate-400 hover:text-brand-navy">
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                <svg x-show="showConfirm" x-cloak class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn-navy text-xs">Update Password</button>
            </form>

            <!-- Site Configuration -->
            <form action="{{ route('admin.settings.update') }}" method="POST" class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3">
                @csrf
                <h2 class="font-serif font-bold text-brand-navy">Site Configuration</h2>
                @foreach($settings as $s)
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">{{ $s->key }} <span class="text-slate-400">({{ $s->group }})</span></label>
                        <input type="text" name="settings[{{ $s->key }}]" value="{{ $s->value }}" class="w-full rounded-lg border-slate-300 text-sm">
                    </div>
                @endforeach
                <button type="submit" class="btn-primary text-xs">Save Settings</button>
            </form>
        </div>

        <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm space-y-3 h-fit">
            <h2 class="font-serif font-bold text-brand-navy">Recent Activity Log</h2>
            <div class="divide-y text-xs max-h-[700px] overflow-y-auto">
                @foreach($logs as $log)
                    <div class="py-2">
                        <div class="flex justify-between font-semibold text-brand-navy">
                            <span>{{ $log->action }}</span>
                            <span class="text-slate-400">{{ $log->created_at?->diffForHumans() }}</span>
                        </div>
                        <p class="text-slate-600">{{ $log->description }}</p>
                        <p class="text-slate-400">{{ $log->user?->email ?? 'System/Guest' }} • {{ $log->ip_address }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
