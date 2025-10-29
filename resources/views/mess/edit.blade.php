<x-layouts.app>
    <div class="max-w-lg p-8 mx-auto mt-10 bg-white border border-gray-100 shadow-lg rounded-2xl">
        <h2 class="mb-6 text-3xl font-extrabold text-center text-gray-800">✏️ Edit Data Mess</h2>

        <form method="POST" action="{{ route('mess.update', $mess->id) }}" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Nama Mess --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Nama Mess</label>
                <input
                    type="text"
                    name="nama_mess"
                    value="{{ old('nama_mess', $mess->nama_mess) }}"
                    class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200 @error('nama_mess') border-red-500 @enderror"
                    placeholder="Masukkan nama mess"
                    required
                >
                @error('nama_mess')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jumlah Kamar --}}
            <div>
                <label class="block mb-1 font-semibold text-gray-700">Total Kamar</label>
                <input
                    type="number"
                    name="jumlah_kamar"
                    value="{{ old('jumlah_kamar', $mess->jumlah_kamar) }}"
                    class="w-full p-3 border rounded-xl focus:ring-2 focus:ring-blue-400 focus:outline-none transition duration-200 @error('jumlah_kamar') border-red-500 @enderror"
                    min="1"
                    placeholder="Masukkan jumlah kamar"
                    required
                >
                @error('jumlah_kamar')
                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tombol --}}
            <div class="flex items-center justify-between pt-4">
                <a href="{{ route('mess.index') }}"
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
