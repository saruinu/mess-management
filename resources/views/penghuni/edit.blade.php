<x-layouts.app>
    <div class="max-w-xl p-8 mx-auto mt-10 bg-white border border-gray-100 shadow-lg rounded-2xl">
        <h2 class="mb-6 text-3xl font-extrabold text-center text-gray-800">👤 Edit Data Penghuni</h2>

        <form method="POST" action="{{ route('penghuni.update', $penghuni->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Pilih Kamar --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Pilih Kamar</label>
                <select
                    name="kamar_id"
                    class="w-full p-3 transition duration-200 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    required
                >
                    @foreach($kamars as $kamar)
                        <option value="{{ $kamar->id }}" {{ $penghuni->kamar_id == $kamar->id ? 'selected' : '' }}>
                            {{ $kamar->mess->nama_mess }} - Kamar {{ $kamar->no_kamar }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Nama --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Nama Lengkap</label>
                <input
                    type="text"
                    name="nama"
                    value="{{ old('nama', $penghuni->nama) }}"
                    class="w-full p-3 transition duration-200 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan nama penghuni"
                    required
                >
            </div>

            {{-- NRP --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">NRP</label>
                <input
                    type="text"
                    name="nrp"
                    value="{{ old('nrp', $penghuni->nrp) }}"
                    class="w-full p-3 transition duration-200 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan NRP"
                    required
                >
            </div>

            {{-- No Telp --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Nomor Telepon</label>
                <input
                    type="text"
                    name="no_telp"
                    value="{{ old('no_telp', $penghuni->no_telp) }}"
                    class="w-full p-3 transition duration-200 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:outline-none"
                    placeholder="Masukkan nomor telepon"
                    required
                >
            </div>

            {{-- Status --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Status</label>
                <div class="flex items-center gap-4">
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status" value="onsite"
                               class="text-green-600 focus:ring-green-500"
                               {{ $penghuni->status == 'onsite' ? 'checked' : '' }}>
                        <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                            Onsite
                        </span>
                    </label>
                    <label class="flex items-center gap-2">
                        <input type="radio" name="status" value="offsite"
                               class="text-red-600 focus:ring-red-500"
                               {{ $penghuni->status == 'offsite' ? 'checked' : '' }}>
                        <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                            Cuti
                        </span>
                    </label>
                </div>
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('penghuni.index') }}"
                   class="px-4 py-2 text-gray-600 transition duration-200 hover:text-gray-800">
                    ← Kembali
                </a>

                <button
                    type="submit"
                    class="px-6 py-2 text-white transition-all duration-300 shadow-md bg-gradient-to-r from-green-500 to-green-600 rounded-xl hover:shadow-lg hover:from-green-600 hover:to-green-700">
                    💾 Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
