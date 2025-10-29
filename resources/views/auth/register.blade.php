<x-guest-layout>
    <div class="flex items-center justify-center bg-gradient-to-br from-blue-100 via-indigo-100 to-white">
        <div class="w-full max-w-md p-8 bg-white border border-gray-200 shadow-lg rounded-2xl">
            <h2 class="mb-6 text-3xl font-extrabold text-center text-gray-800">
                Buat Akun Baru 📝
            </h2>
            <p class="mb-8 text-sm text-center text-gray-500">
                Daftar Untuk Mengakses Sistem Manajemen Mess
            </p>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-4">
                    <x-input-label for="name" :value="__('Nama Lengkap')" />
                    <x-text-input
                        id="name"
                        class="block w-full mt-1 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                        type="text"
                        name="name"
                        :value="old('name')"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Nama Lengkap Anda"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                </div>

                <!-- Email Address -->
                <div class="mb-4">
                    <x-input-label for="email" :value="__('Alamat Email')" />
                    <x-text-input
                        id="email"
                        class="block w-full mt-1 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                        type="email"
                        name="email"
                        :value="old('email')"
                        required
                        autocomplete="username"
                        placeholder="contoh@email.com"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <x-input-label for="password" :value="__('Kata Sandi')" />
                    <x-text-input
                        id="password"
                        class="block w-full mt-1 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        placeholder="••••••••"
                    />
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                </div>

                <!-- Confirm Password -->
                <div class="mb-6">
                    <x-input-label for="password_confirmation" :value="__('Konfirmasi Kata Sandi')" />
                    <x-text-input
                        id="password_confirmation"
                        class="block w-full mt-1 border-gray-300 rounded-lg focus:border-indigo-500 focus:ring-indigo-500"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi kata sandi"
                    />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>

                <x-primary-button class="justify-center w-full py-3 font-semibold text-white transition bg-indigo-600 rounded-lg hover:bg-indigo-700">
                    {{ __('Daftar Sekarang') }}
                </x-primary-button>

                <p class="mt-6 text-sm text-center text-gray-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-indigo-600 hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </form>
        </div>
    </div>
</x-guest-layout>
