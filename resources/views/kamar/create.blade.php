<x-layouts.app>
    <div class="max-w-2xl p-8 mx-auto bg-white shadow-xl rounded-2xl">
        <h2 class="flex items-center mb-6 text-3xl font-extrabold text-gray-800">
            🏡 <span class="ml-2">Tambah Kamar Baru</span>
        </h2>

        {{-- Notifikasi error --}}
        @if ($errors->any())
            <div class="p-4 mb-4 text-sm text-red-800 bg-red-100 border border-red-200 rounded-lg">
                <strong>Terjadi kesalahan:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('kamar.store') }}" class="space-y-5">
            @csrf

            {{-- Pilih Mess --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Pilih Mess</label>
                <select name="mess_id"
                        class="w-full p-3 text-gray-700 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        required>
                    <option value="">-- Pilih Mess --</option>
                    @foreach($messes as $mess)
                        <option value="{{ $mess->id }}">{{ $mess->nama_mess }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Nomor Kamar --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Nomor Kamar</label>
                <input type="text" name="no_kamar"
                       class="w-full p-3 text-gray-700 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Masukkan nomor kamar" required>
            </div>

            {{-- Kapasitas --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Kapasitas</label>
                <input type="number" name="kapasitas"
                       class="w-full p-3 text-gray-700 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                       placeholder="Masukkan kapasitas kamar" required>
            </div>

            {{-- Status --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Status</label>
                <select name="status"
                        class="w-full p-3 text-gray-700 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        required>
                    <option value="available">Available</option>
                    <option value="full">Full</option>
                </select>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('kamar.index') }}"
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
