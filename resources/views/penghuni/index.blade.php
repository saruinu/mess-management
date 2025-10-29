<x-layouts.app>
    <div class="flex flex-col gap-4 mb-8 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="flex items-center gap-2 text-3xl font-semibold tracking-tight text-gray-800 dark:text-gray-100">
            </h2>
        </div>

        {{-- 🔍 Search + Tambah + Export --}}
        <div class="flex flex-col items-center gap-3 sm:flex-row sm:space-x-3">
            {{-- Form Search --}}
            <form method="GET" action="{{ route('penghuni.index') }}" class="relative w-full sm:w-64">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama / NRP / mess..."
                    class="w-full py-2.5 pl-10 pr-4 text-sm text-gray-700 placeholder-gray-400 bg-white border border-gray-200 shadow-sm rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-blue-400 focus:outline-none transition-all duration-200 dark:bg-slate-800 dark:border-slate-700 dark:text-gray-200 dark:placeholder-gray-500">
                <svg xmlns="http://www.w3.org/2000/svg"
                    class="absolute w-5 h-5 text-gray-400 left-3 top-3 dark:text-gray-500"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-4.35-4.35M16.65 10.5a6.15 6.15 0 11-12.3 0 6.15 6.15 0 0112.3 0z" />
                </svg>
            </form>

            {{-- Tombol Tambah --}}
            <a href="{{ route('penghuni.create') }}"
                class="px-4 py-2.5 text-sm font-semibold text-amber-400 transition-all duration-300 rounded-xl shadow
                       bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-slate-700
                       hover:shadow-lg focus:ring-2 focus:ring-offset-1 focus:ring-amber-400
                       dark:from-amber-500 dark:to-amber-600 dark:text-slate-900 dark:hover:from-amber-400 dark:hover:to-amber-500">
                + Tambah Penghuni
            </a>

            {{-- Tombol Export --}}
            <div class="relative inline-block text-left">
                <div>
                    <button id="dropdownDownloadButton" type="button"
                        class="inline-flex items-center px-4 py-2 text-sm font-semibold text-white transition-all duration-200 shadow bg-gradient-to-r from-indigo-500 to-blue-600 rounded-xl hover:from-indigo-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-1 focus:ring-indigo-400 dark:from-indigo-400 dark:to-blue-500 dark:text-slate-900 dark:hover:from-indigo-300 dark:hover:to-blue-400"
                        aria-haspopup="true" aria-expanded="false">
                        <i class="mr-2 fa-solid fa-download"></i>
                        Download
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>
                </div>

                <div id="dropdownMenu"
                    class="absolute right-0 z-50 hidden mt-2 origin-top-right bg-white border border-gray-200 divide-y divide-gray-100 shadow-lg w-44 rounded-xl ring-1 ring-black ring-opacity-5 focus:outline-none dark:bg-slate-800 dark:border-slate-700 dark:divide-slate-700">
                    <div class="py-1">
                        <a href="{{ route('penghuni.export', 'pdf') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition dropdown-item hover:bg-red-50 hover:text-red-600 dark:text-gray-200 dark:hover:bg-red-900/40">
                            <i class="mr-2 text-red-500 fa-solid fa-file-pdf"></i> PDF
                        </a>
                        <a href="{{ route('penghuni.export', 'xlsx') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition dropdown-item hover:bg-green-50 hover:text-green-600 dark:text-gray-200 dark:hover:bg-green-900/40">
                            <i class="mr-2 text-green-500 fa-solid fa-file-excel"></i> Excel
                        </a>
                        <a href="{{ route('penghuni.export', 'csv') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 transition dropdown-item hover:bg-blue-50 hover:text-blue-600 dark:text-gray-200 dark:hover:bg-blue-900/40">
                            <i class="mr-2 text-blue-500 fa-solid fa-file-csv"></i> CSV
                        </a>
                    </div>
                </div>
            </div>

            {{-- Notifikasi --}}
            <div id="downloadNotification"
                class="fixed hidden px-4 py-2 text-sm text-white bg-indigo-600 rounded-lg shadow-lg top-6 right-6 animate-fade-in dark:bg-indigo-500">
                <i class="mr-1 text-white fa-solid fa-circle-check"></i>
                Mengunduh file...
            </div>
        </div>
    </div>

    {{-- ✅ Notifikasi Sukses --}}
    @if(session('success'))
        <div class="flex items-center p-4 mb-6 text-green-800 border border-green-200 shadow-sm bg-green-50 rounded-xl animate-fade-in dark:bg-green-900 dark:border-green-700 dark:text-green-100">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-2 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M5 13l4 4L19 7" />
            </svg>
            <span class="text-sm font-medium">{{ session('success') }}</span>
        </div>
    @endif

    {{-- 🧾 Tabel Data Penghuni --}}
    <div class="overflow-hidden bg-white border border-gray-100 shadow-md rounded-2xl dark:bg-slate-800 dark:border-slate-700 dark:text-gray-100">
        <table class="w-full border-collapse">
            <thead class="text-sm font-semibold text-gray-200 bg-gradient-to-r from-slate-900 to-slate-800 dark:from-slate-700 dark:to-slate-600">
                <tr>
                    <th class="px-4 py-3 text-left">No</th>
                    <th class="px-4 py-3 text-left">Nama Penghuni</th>
                    <th class="px-4 py-3 text-left">NRP</th>
                    <th class="px-4 py-3 text-left">No Telp</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3 text-center">Kamar</th>
                    <th class="px-4 py-3 text-center">Mess</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="text-gray-700 divide-y divide-gray-100 dark:divide-slate-700 dark:text-gray-200">
                @forelse($penghunis as $p)
                    <tr class="transition-all hover:bg-blue-50/60 dark:hover:bg-slate-700/60">
                        <td class="px-4 py-3 text-gray-500 dark:text-gray-400">{{ $loop->iteration }}</td>
                        <td class="px-4 py-3 font-semibold text-gray-800 dark:text-gray-100">{{ $p->nama }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $p->nrp }}</td>
                        <td class="px-4 py-3 text-gray-600 dark:text-gray-300">{{ $p->no_telp }}</td>

                        {{-- 🟢 Kolom Status --}}
                        <td class="px-4 py-3 text-center">
                            @if($p->status === 'onsite')
                                <span class="px-2.5 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full dark:bg-green-800 dark:text-green-300">
                                    🟢 Onsite
                                </span>
                            @elseif($p->status === 'offsite')
                                <span class="px-2.5 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full dark:bg-red-800 dark:text-red-300">
                                    🔴 Cuti
                                </span>
                            @else
                                <span class="px-2.5 py-1 text-xs font-semibold text-gray-700 bg-gray-100 rounded-full dark:bg-gray-700 dark:text-gray-300">
                                    ⚪ Tidak Diketahui
                                </span>
                            @endif
                        </td>

                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-1 text-xs font-medium text-indigo-700 bg-indigo-100 rounded-full dark:bg-indigo-800 dark:text-indigo-300">
                                {{ $p->kamar->no_kamar }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <span class="px-2.5 py-1 text-xs font-medium text-blue-700 bg-blue-100 rounded-full dark:bg-blue-800 dark:text-blue-300">
                                {{ $p->kamar->mess->nama_mess }}
                            </span>
                        </td>
                        <td class="px-4 py-3 space-x-2 text-center">
                            <a href="{{ route('penghuni.edit', $p->id) }}"
                               class="inline-flex items-center px-3 py-1 text-xs font-semibold text-yellow-800 transition-colors bg-yellow-100 rounded-lg hover:bg-yellow-200 dark:bg-yellow-600 dark:text-slate-900 dark:hover:bg-yellow-500">
                                ✏️ Edit
                            </a>
                            <form action="{{ route('penghuni.destroy', $p->id) }}" method="POST" class="inline"
                                  onsubmit="return confirm('Yakin ingin menghapus penghuni ini?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center px-3 py-1 text-xs font-semibold text-white transition-colors bg-red-500 rounded-lg hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500">
                                    🗑️ Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-6 text-sm text-center text-gray-400 dark:text-gray-500">
                            Tidak ada data penghuni ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>
