<x-layouts.app>
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-semibold text-gray-800 dark:text-gray-100"></h2>
        <a href="{{ route('mess.create') }}"
            class="px-4 py-2.5 text-sm font-semibold text-amber-400 transition-all duration-300 rounded-xl shadow
                   bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-slate-700
                   hover:shadow-lg focus:ring-2 focus:ring-offset-1 focus:ring-amber-400
                   dark:from-amber-500 dark:to-amber-600 dark:text-slate-900 dark:hover:from-amber-400 dark:hover:to-amber-500">
            + Tambah Mess
        </a>
    </div>

    {{-- 🔔 Notifikasi Sukses --}}
    @if(session('success'))
        <div class="flex items-center p-4 mb-4 text-green-700 bg-green-100 border-l-4 border-green-500 rounded dark:text-green-100 dark:bg-green-900 dark:border-green-400">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    {{-- 🧾 Tabel Data Mess --}}
    <div class="overflow-hidden bg-white shadow rounded-xl dark:bg-slate-800 dark:text-gray-100">
        <table class="w-full border-collapse">
            <thead class="text-sm font-semibold text-gray-200 bg-gradient-to-r from-slate-900 to-slate-800 dark:from-slate-700 dark:to-slate-600">
                <tr>
                    <th class="p-3 text-center">No</th>
                    <th class="p-3 text-center">Nama Mess</th>
                    <th class="p-3 text-center">Total Kamar</th>
                    <th class="p-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 dark:text-gray-200">
                @forelse($messes as $mess)
                    <tr class="transition border-b hover:bg-blue-50 dark:hover:bg-slate-700 dark:border-slate-700">
                        <td class="p-3 text-center text-gray-600 dark:text-gray-300">{{ $loop->iteration }}</td>
                        <td class="p-3 font-medium text-center">{{ $mess->nama_mess }}</td>
                        <td class="p-3 font-medium text-center">{{ $mess->jumlah_kamar }}</td>
                        <td class="p-3 space-x-2 text-center">
                            <a href="{{ route('mess.edit', $mess->id) }}"
                               class="inline-flex items-center px-3 py-1 text-sm font-semibold text-yellow-800 transition bg-yellow-200 rounded hover:bg-yellow-300 dark:bg-yellow-600 dark:text-slate-900 dark:hover:bg-yellow-500">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('mess.destroy', $mess->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus mess ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1 text-sm font-semibold text-white transition bg-red-500 rounded hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="p-4 text-center text-gray-500 dark:text-gray-400">
                            Tidak ada data mess ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
