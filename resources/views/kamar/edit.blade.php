<x-layouts.app>
    <div class="max-w-2xl p-8 mx-auto bg-white border border-gray-100 shadow-lg rounded-2xl">
        <h2 class="flex items-center gap-2 mb-6 text-3xl font-bold text-gray-800">
            <svg xmlns="http://www.w3.org/2000/svg"
                 class="text-green-500 w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M11 17l-5-5m0 0l5-5m-5 5h12" />
            </svg>
            Edit Data Kamar
        </h2>

        <form method="POST" action="{{ route('kamar.update', $kamar->id) }}" class="space-y-5">
            @csrf @method('PUT')

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Pilih Mess</label>
                <select name="mess_id"
                        class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400"
                        required>
                    @foreach($messes as $mess)
                        <option value="{{ $mess->id }}" {{ $mess->id == $kamar->mess_id ? 'selected' : '' }}>
                            {{ $mess->nama_mess }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Nomor Kamar</label>
                <input type="text" name="no_kamar" value="{{ $kamar->no_kamar }}"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400"
                       placeholder="Masukkan nomor kamar" required>
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Kapasitas</label>
                <input type="number" name="kapasitas" value="{{ $kamar->kapasitas }}"
                       class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400"
                       placeholder="Masukkan kapasitas kamar" required>
            </div>

            <div>
                <label class="block mb-2 text-sm font-semibold text-gray-700">Status</label>
                <select name="status"
                        class="w-full p-3 transition border border-gray-300 rounded-lg outline-none focus:ring-2 focus:ring-green-400 focus:border-green-400"
                        required>
                    <option value="available" {{ $kamar->status == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="full" {{ $kamar->status == 'full' ? 'selected' : '' }}>Full</option>
                </select>
            </div>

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
                        class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow transition">
                    💾 Update Data
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>
