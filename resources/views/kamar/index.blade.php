<x-layouts.app>
    <!-- 🔘 Header -->
    <div class="flex flex-col items-start justify-between mb-6 space-y-3 sm:flex-row sm:items-center sm:space-y-0">
        <h2 class="text-3xl font-semibold text-gray-800 dark:text-gray-100"></h2>

        <div class="flex items-center space-x-3">
            <a href="{{ route('kamar.create') }}"
                class="px-4 py-2.5 text-sm font-semibold text-amber-400 transition-all duration-300 rounded-xl shadow bg-gradient-to-r from-slate-900 to-slate-800 hover:from-slate-800 hover:to-slate-700 hover:shadow-lg focus:ring-2 focus:ring-offset-1 focus:ring-amber-400">
                + Tambah
            </a>
        </div>
    </div>

    <!-- ✅ Notifikasi -->
    @if(session('success'))
        <div
            class="fixed z-50 flex items-center p-3 text-sm text-green-700 bg-green-100 border-l-4 border-green-500 rounded top-4 right-4 dark:bg-green-900 dark:text-green-200">
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- 📦 Kamar per Mess -->
    <div class="space-y-3">
        @forelse($kamars as $namaMess => $listKamar)
            <div x-data="{ open: false }"
                class="border border-gray-200 rounded-lg shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <!-- 🔹 Header Mess -->
                <button @click="open = !open"
                    class="flex items-center justify-between w-full px-5 py-3 text-sm font-semibold text-gray-800 transition bg-white rounded-lg dark:text-gray-100 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-gray-600">
                    <span class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-blue-500" viewBox="0 0 20 20"
                            fill="currentColor">
                            <path
                                d="M10.707 1.293a1 1 0 00-1.414 0L2 8.586V17a1 1 0 001 1h14a1 1 0 001-1V8.586l-7.293-7.293zM10 3.414L16 9.414V16H4v-6.586l6-6z" />
                        </svg>
                        {{ $namaMess }}
                    </span>

                    <svg x-show="!open" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4v16m8-8H4" />
                    </svg>
                    <svg x-show="open" xmlns="http://www.w3.org/2000/svg"
                        class="w-5 h-5 text-gray-500 transition-transform duration-200" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 12H4" />
                    </svg>
                </button>

                <!-- 📋 Tabel Kamar -->
                <div x-show="open" x-collapse class="overflow-hidden">
                    <table
                        class="w-full text-sm bg-white border-t border-gray-100 dark:bg-gray-800 dark:border-gray-700">
                        <thead>
                            <tr class="text-gray-600 dark:text-gray-300 bg-gray-50 dark:bg-gray-700">
                                <th class="px-4 py-2 text-left">No</th>
                                <th class="px-4 py-2 text-left">No Kamar</th>
                                <th class="px-4 py-2 text-center">Kapasitas</th>
                                <th class="px-4 py-2 text-center">Penghuni</th>
                                <th class="px-4 py-2 text-center">Status</th>
                                <th class="px-4 py-2 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($listKamar as $index => $kamar)
                                @php
                                    $jumlahPenghuni = $kamar->penghunis()->where('status', 'onsite')->count();
                                    $sisa = $kamar->kapasitas - $jumlahPenghuni;
                                    if ($sisa == 0) {
                                        $warna = 'bg-red-100 text-red-700 dark:bg-red-800 dark:text-red-200';
                                        $label = "Full ($jumlahPenghuni/$kamar->kapasitas)";
                                    } else {
                                        $warna = 'bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200';
                                        $label = "Available ($jumlahPenghuni/$kamar->kapasitas)";
                                    }
                                @endphp

                                <tr class="transition border-b border-gray-100 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                    <td class="px-4 py-2 text-gray-800 dark:text-gray-200">{{ $index + 1 }}</td>
                                    <td class="px-4 py-2 font-medium text-gray-800 dark:text-gray-100">{{ $kamar->no_kamar }}</td>
                                    <td class="px-4 py-2 text-center text-gray-800 dark:text-gray-200">{{ $kamar->kapasitas }}</td>
                                    <td class="px-4 py-2 text-center text-gray-800 dark:text-gray-200">{{ $jumlahPenghuni }}</td>
                                    <td class="px-4 py-2 text-center">
                                        <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $warna }}">
                                            {{ $label }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-2 space-x-2 text-center">
                                        <a href="{{ route('kamar.edit', $kamar->id) }}" class="text-yellow-600 dark:text-yellow-400 hover:text-yellow-800 dark:hover:text-yellow-300">✏️</a>
                                        <form action="{{ route('kamar.destroy', $kamar->id) }}" method="POST"
                                            class="inline"
                                            onsubmit="return confirm('Yakin ingin menghapus kamar ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit"
                                                class="text-red-500 dark:text-red-400 hover:text-red-700 dark:hover:text-red-300">🗑️</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @empty
            <div
                class="p-4 text-center text-gray-500 rounded-lg dark:text-gray-300 bg-gray-50 dark:bg-gray-800">
                Tidak ada data kamar ditemukan.
            </div>
        @endforelse
    </div>

    <!-- ⚙️ Script Alpine & Toggle -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>

    <script>
        const themeToggleBtn = document.getElementById('theme-toggle');
        const darkIcon = document.getElementById('theme-toggle-dark-icon');
        const lightIcon = document.getElementById('theme-toggle-light-icon');

        // cek tema tersimpan
        if (localStorage.getItem('color-theme') === 'dark' ||
            (!('color-theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
            lightIcon.classList.remove('hidden');
        } else {
            darkIcon.classList.remove('hidden');
        }

        themeToggleBtn.addEventListener('click', function() {
            darkIcon.classList.toggle('hidden');
            lightIcon.classList.toggle('hidden');
            if (document.documentElement.classList.contains('dark')) {
                document.documentElement.classList.remove('dark');
                localStorage.setItem('color-theme', 'light');
            } else {
                document.documentElement.classList.add('dark');
                localStorage.setItem('color-theme', 'dark');
            }
        });
    </script>
</x-layouts.app>
