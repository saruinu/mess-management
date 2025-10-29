<x-guest-layout>
    <div class="flex items-center justify-center bg-gradient-to-br from-yellow-50 via-green-50 to-red-100 dark:from-gray-900 dark:via-gray-900 dark:to-gray-800">
        <div class="w-full max-w-md p-8 bg-white border border-gray-200 shadow-2xl rounded-2xl">

            <!-- Logo -->
            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/ASTO.png') }}" alt="Logo ASTO" class="w-20 h-20 drop-shadow-lg">
            </div>

            <!-- Judul -->
            <h2 class="mb-3 text-3xl font-extrabold text-center text-gray-800">
                Selamat Datang 👋
            </h2>
            <p class="mb-8 text-sm text-center text-gray-600">
                Silakan Masuk Untuk Melanjutkan Ke Sistem Manajemen Mess ASTO
            </p>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email Address -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Email')" />
                    <x-text-input
                        id="email"
                        class="block w-full mt-1 border-gray-300 rounded-lg focus:border-amber-500 focus:ring-amber-500"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="contoh@email.com"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Password')" />
                    <x-text-input
                        id="password"
                        class="block w-full mt-1 border-gray-300 rounded-lg focus:border-amber-500 focus:ring-amber-500"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between mb-4">
                    <label for="remember_me" class="inline-flex items-center">
                        <input id="remember_me" type="checkbox" class="border-gray-300 rounded text-amber-600 focus:ring-amber-500" name="remember">
                        <span class="ml-2 text-sm text-gray-600">{{ __('Ingat saya') }}</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm font-medium text-amber-600 hover:text-amber-700"
                           href="{{ route('password.request') }}">
                            {{ __('Lupa password?') }}
                        </a>
                    @endif
                </div>

                <!-- Button -->
                <x-primary-button class="justify-center w-full py-3 font-semibold text-white transition rounded-lg bg-amber-600 hover:bg-amber-700 focus:ring-4 focus:ring-amber-300">
                    {{ __('Masuk') }}
                </x-primary-button>

                <!-- Footer -->
                <p class="mt-6 text-sm text-center text-gray-500">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-amber-600 hover:underline">
                        Daftar Sekarang
                    </a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
