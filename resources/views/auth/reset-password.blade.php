<x-guest-layout>
    <div class="flex items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-blue-100">
        <div class="w-full max-w-md p-8 bg-white shadow-xl rounded-2xl">

            <!-- Judul -->
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-semibold text-gray-800">Reset Password</h1>
                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Masukkan password baru Anda di bawah ini untuk mengatur ulang akun Anda.') }}
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-5">
                @csrf

                <!-- Token Reset -->
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <!-- Email -->
                <div>
                    <x-input-label for="email" :value="__('Alamat Email')" class="text-gray-700" />
                    <x-text-input id="email"
                        type="email"
                        name="email"
                        :value="old('email', $request->email)"
                        required autofocus
                        autocomplete="username"
                        class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-blue-400 focus:border-blue-400" />
                    <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-500" />
                </div>

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password Baru')" class="text-gray-700" />
                    <x-text-input id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-blue-400 focus:border-blue-400" />
                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="text-gray-700" />
                    <x-text-input id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-blue-400 focus:border-blue-400" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2 text-red-500" />
                </div>

                <!-- Tombol -->
                <div class="flex justify-end">
                    <x-primary-button class="px-6 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring focus:ring-blue-200">
                        {{ __('Reset Password') }}
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>
