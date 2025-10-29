<x-guest-layout>
    <div class="flex items-center justify-center bg-gradient-to-br from-indigo-50 via-white to-blue-100">
        <div class="w-full max-w-md p-8 bg-white shadow-xl rounded-2xl">

            <!-- Judul -->
            <div class="mb-6 text-center">
                <h1 class="text-2xl font-semibold text-gray-800">Verifikasi Email</h1>
                <p class="mt-2 text-sm text-gray-600">
                    {{ __('Terima kasih telah mendaftar! Silakan verifikasi email Anda dengan mengklik tautan yang telah kami kirimkan ke alamat email Anda.') }}
                </p>
            </div>

            <!-- Pesan Status -->
            @if (session('status') == 'verification-link-sent')
                <div class="p-3 mb-5 text-sm text-green-700 bg-green-100 border border-green-200 rounded-lg">
                    {{ __('Tautan verifikasi baru telah dikirim ke email Anda.') }}
                </div>
            @endif

            <!-- Tombol Aksi -->
            <div class="flex items-center justify-between mt-6">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <x-primary-button class="px-5 py-2 text-sm text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:ring focus:ring-blue-200">
                        {{ __('Kirim Ulang Email Verifikasi') }}
                    </x-primary-button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                        class="text-sm text-gray-600 underline rounded-md hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-400">
                        {{ __('Keluar') }}
                    </button>
                </form>
            </div>

        </div>
    </div>
</x-guest-layout>
