<x-layouts.app>
    <div class="max-w-2xl p-8 mx-auto bg-white border border-gray-100 shadow-lg rounded-2xl">
        <h2 class="flex items-center gap-2 mb-6 text-3xl font-bold text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="text-blue-500 w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-4 0h4" />
            </svg>
            Tambah Mess Baru
        </h2>

        <form method="POST" action="{{ route('mess.store') }}" class="space-y-5">
            @csrf

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Nama Mess</label>
                <input type="text" name="nama_mess"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                       placeholder="Masukkan nama mess" required>
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Total Kamar</label>
                <input type="number" name="jumlah_kamar"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                       placeholder="Masukkan jumlah kamar" required>
            </div>

            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('mess.index') }}"
                   class="flex items-center gap-1 font-medium text-gray-600 transition hover:text-gray-900">
                    <svg xmlns="http://www.w3.org/2000/svg"
                         class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali
                </a>

                <button type="submit"
                        class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
