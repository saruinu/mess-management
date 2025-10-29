<x-layouts.app>
    <div class="max-w-2xl p-8 mx-auto bg-white border border-gray-100 shadow-lg rounded-2xl">
        <h2 class="flex items-center gap-2 mb-6 text-3xl font-bold text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="text-blue-500 w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 11c0 3.314 2.686 6 6 6M12 11a6 6 0 00-6 6m6-6V5m0 6v6" />
            </svg>
            Tambah Penghuni Baru
        </h2>

        <form method="POST" action="{{ route('penghuni.store') }}" class="space-y-5">
            @csrf

            {{-- Pilih Kamar --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Pilih Kamar</label>
                <select name="kamar_id" class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400" required>
                    <option value="">-- Pilih Kamar --</option>
                    @foreach($kamars as $kamar)
                        <option value="{{ $kamar->id }}">
                            {{ $kamar->mess->nama_mess }} - Kamar {{ $kamar->no_kamar }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Nama --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Nama</label>
                <input type="text" name="nama"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                       placeholder="Masukkan nama penghuni" required>
            </div>

            {{-- NRP --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">NRP</label>
                <input type="text" name="nrp"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                       placeholder="Masukkan NRP" required>
            </div>

            {{-- No Telp --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">No Telp</label>
                <input type="text" name="no_telp"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-blue-400 focus:border-blue-400"
                       placeholder="Masukkan nomor telepon" required>
            </div>

            {{-- Status (Onsite / Offsite) --}}
            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Status</label>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status" value="onsite" class="text-green-600 focus:ring-green-500" checked>
                        <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                            Onsite
                        </span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status" value="offsite" class="text-red-600 focus:ring-red-500">
                        <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                            Cuti
                        </span>
                    </label>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('penghuni.index') }}"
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
