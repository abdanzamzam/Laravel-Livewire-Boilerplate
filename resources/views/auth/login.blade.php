<x-guest-layout>
    <div class="space-y-6">
        <div class="text-center">
            <h2 class="text-2xl font-bold text-text">{{ __('Selamat Datang') }}</h2>
            <p class="text-sm text-text-muted mt-1">{{ __('Silakan masuk ke akun Anda') }}</p>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <!-- Email -->
            <div>
                <label for="email" class="label">{{ __('Email') }}</label>
                <input id="email" type="email" name="email" :value="old('email')" required autofocus autocomplete="username"
                    class="input"
                    placeholder="nama@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <!-- Password -->
            <div>
                <label for="password" class="label">{{ __('Password') }}</label>
                <input id="password" type="password" name="password" required autocomplete="current-password"
                    class="input"
                    placeholder="••••••••" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <!-- Remember Me + Forgot Password -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="flex items-center gap-2 text-sm text-text-muted cursor-pointer">
                    <input id="remember_me" type="checkbox" name="remember"
                        class="w-4 h-4 rounded border-border text-primary-600 focus:ring-primary-500" />
                    {{ __('Ingat saya') }}
                </label>

                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}" class="text-sm text-primary-600 hover:text-primary-700 font-medium">
                        {{ __('Lupa password?') }}
                    </a>
                @endif
            </div>

            <!-- Submit -->
            <button type="submit" class="btn btn-primary w-full btn-lg">
                {{ __('Masuk') }}
            </button>

            <!-- Register Link -->
            @if (Route::has('register'))
                <p class="text-center text-sm text-text-muted">
                    {{ __('Belum punya akun?') }}
                    <a href="{{ route('register') }}" class="text-primary-600 hover:text-primary-700 font-medium">
                        {{ __('Daftar') }}
                    </a>
                </p>
            @endif
        </form>

        <!-- Demo Accounts (Dev only) -->
        @env('local')
        <div class="border-t border-border pt-4 mt-4">
            <p class="text-xs text-text-light font-medium mb-2">Demo Akun (Development)</p>
            <div class="space-y-1 text-xs text-text-muted">
                <p>Admin: <code class="bg-surface-secondary px-1.5 py-0.5 rounded">admin@example.com</code> / <code class="bg-surface-secondary px-1.5 py-0.5 rounded">password</code></p>
                <p>User: <code class="bg-surface-secondary px-1.5 py-0.5 rounded">user@example.com</code> / <code class="bg-surface-secondary px-1.5 py-0.5 rounded">password</code></p>
            </div>
        </div>
        @endenv
    </div>
</x-guest-layout>
