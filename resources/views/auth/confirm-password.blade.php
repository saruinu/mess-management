<x-guest-layout>
    <div class="flex items-center justify-center bg-gradient-to-br from-blue-50 via-white to-blue-100">
        <div class="w-full max-w-md p-8 bg-white shadow-xl rounded-2xl">

            <div class="flex justify-center mb-6">
                <img src="{{ asset('images/ASTO.png') }}" alt="Logo ASTO" class="w-20 h-20 drop-shadow-lg">
            </div>

            <div class="mb-6 text-center">
                <h1 class="text-2xl font-semibold text-gray-800">Konfirmasi Password</h1>
                <p class="mt-2 text-sm text-gray-500">
                    {{ __('Area ini aman. Silakan konfirmasi password Anda sebelum melanjutkan.') }}
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
                @csrf

                <!-- Password -->
                <div>
                    <x-input-label for="password" :value="__('Password')" class="text-gray-700" />

                    <x-text-input id="password"
                        class="block w-full mt-1 border-gray-300 rounded-lg shadow-sm focus:ring-blue-400 focus:border-blue-400"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password" />

                    <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-500" />
                </div>

                <!-- Tombol Konfirmasi -->
                <div class="flex justify-end">
                    <x-primary-button class="px-6 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring focus:ring-blue-200">
                        {{ __('Konfirmasi') }}
                    </x-primary-button>
                </div>
            </form>

        </div>
    </div>
</x-guest-layout>
