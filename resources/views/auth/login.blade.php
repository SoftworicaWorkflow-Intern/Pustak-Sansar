<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" x-data="{ email: @js(old('email', '')), password: '' }">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" x-model="email" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            x-model="password"
                            required autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded border-gray-300 text-brand-navy shadow-sm focus:ring-brand-navy" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-brand-navy" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif

            <x-primary-button class="ms-3 bg-brand-navy hover:bg-brand-red">
                {{ __('Log in') }}
            </x-primary-button>
        </div>

        @if(app()->isLocal())
            <div class="mt-5 pt-4 border-t border-brand-navy/10 text-xs text-brand-ink/75 space-y-1.5">
                <div class="font-semibold text-brand-navy">Local Seeded Admin Account:</div>
                <div>Email: <code>admin@pustaksansar.com.np</code> • Password: <code>Password@123</code></div>
                <button type="button"
                        @click="email = 'admin@pustaksansar.com.np'; password = 'Password@123'"
                        class="text-brand-red font-semibold hover:underline">
                    Fill Admin Credentials
                </button>
            </div>
        @endif
    </form>
</x-guest-layout>
