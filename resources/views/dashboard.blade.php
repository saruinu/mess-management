<x-layouts.app>
    <div class="p-6 space-y-10">

        <!-- HEADER -->
        <div class="flex flex-col mb-4 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="flex items-center gap-2 text-3xl font-bold text-gray-800 dark:text-gray-100">
            </h2>
            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ \Carbon\Carbon::now()->timezone('Asia/Jakarta')->translatedFormat('d F Y. H:i') }}
            </p>
        </div>

        <!-- GRID CARD -->
        <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-7">
            @php
                $cards = [
                    ['title' => 'Jumlah Mess', 'value' => $jumlahMess, 'icon' => '🏢', 'route' => route('mess.index')],
                    ['title' => 'Jumlah Kamar', 'value' => $jumlahKamar, 'icon' => '🛏️', 'route' => route('kamar.index')],
                    ['title' => 'Penghuni', 'value' => $jumlahPenghuni, 'icon' => '👥', 'route' => route('penghuni.index')],
                    ['title' => 'Kamar Tersedia', 'value' => $kamarAvailable, 'icon' => '✅', 'route' => route('kamar.index', ['status' => 'available'])],
                    ['title' => 'Kamar Penuh', 'value' => $kamarFull, 'icon' => '❌', 'route' => route('kamar.index', ['status' => 'full'])],
                    ['title' => 'Penghuni Onsite', 'value' => $penghuniOnsite ?? 0, 'icon' => '🟢', 'route' => route('penghuni.index', ['status' => 'Onsite'])],
                    ['title' => 'Penghuni Cuti', 'value' => $penghuniOffsite ?? 0, 'icon' => '🔴', 'route' => route('penghuni.index', ['status' => 'Offsite'])],
                ];
            @endphp

            @foreach($cards as $card)
                <a href="{{ $card['route'] }}"
                   class="p-5 transition-all duration-300 bg-white border border-gray-100 shadow-sm group rounded-2xl hover:shadow-md hover:-translate-y-1 dark:bg-gray-800 dark:border-gray-700 dark:hover:shadow-gray-900">
                    <div class="flex flex-col items-center text-center">
                        <div class="flex items-center justify-center w-12 h-12 mb-2 text-2xl bg-gray-100 rounded-full dark:bg-gray-700">
                            {{ $card['icon'] }}
                        </div>
                        <h3 class="text-sm font-medium text-gray-600 dark:text-gray-300 group-hover:text-gray-800 dark:group-hover:text-white">
                            {{ $card['title'] }}
                        </h3>
                        <p class="mt-1 text-3xl font-extrabold text-gray-800 dark:text-white">
                            {{ $card['value'] }}
                        </p>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- STATISTIK -->
        <div class="grid grid-cols-1 gap-6 mt-10 lg:grid-cols-2">

            <!-- STATUS KAMAR -->
            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-3xl dark:bg-gray-800 dark:border-gray-700">
                <h3 class="mb-6 text-lg font-semibold text-center text-gray-800 dark:text-gray-100">
                    📊 Status Ketersediaan Kamar
                </h3>

                @php
                    $kamarAvailable = \App\Models\Kamar::where('status', 'Available')->count();
                    $kamarFull = \App\Models\Kamar::where('status', 'Full')->count();
                    $totalKamar = $kamarAvailable + $kamarFull;
                    $persenAvailable = $totalKamar > 0 ? ($kamarAvailable / $totalKamar) * 100 : 0;
                    $persenFull = $totalKamar > 0 ? ($kamarFull / $totalKamar) * 100 : 0;
                @endphp

                <div class="flex justify-center gap-10">
                    <!-- Tersedia -->
                    <div class="text-center">
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="54" stroke="#374151" stroke-width="10" fill="transparent"
                                    class="dark:stroke-gray-600" />
                                <circle cx="64" cy="64" r="54" stroke="#10b981" stroke-width="10"
                                    fill="transparent" stroke-dasharray="339.292"
                                    stroke-dashoffset="{{ 339.292 - (339.292 * $persenAvailable / 100) }}"
                                    stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-bold text-emerald-700 dark:text-emerald-400">
                                    {{ round($persenAvailable) }}%
                                </span>
                                <span class="text-xs text-gray-600 dark:text-gray-300">Tersedia</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-700 dark:text-gray-400">{{ $kamarAvailable }} Kamar</p>
                        </div>
                    </div>

                    <!-- Penuh -->
                    <div class="text-center">
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="54" stroke="#374151" stroke-width="10" fill="transparent"
                                    class="dark:stroke-gray-600" />
                                <circle cx="64" cy="64" r="54" stroke="#ef4444" stroke-width="10"
                                    fill="transparent" stroke-dasharray="339.292"
                                    stroke-dashoffset="{{ 339.292 - (339.292 * $persenFull / 100) }}"
                                    stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-bold text-red-700 dark:text-red-400">
                                    {{ round($persenFull) }}%
                                </span>
                                <span class="text-xs text-gray-600 dark:text-gray-300">Penuh</span>
                            </div>
                            <p class="mt-2 text-sm text-gray-700 dark:text-gray-400">{{ $kamarFull }} Kamar</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- STATISTIK PENGHUNI -->
            <div class="p-8 bg-white border border-gray-100 shadow-sm rounded-3xl dark:bg-gray-800 dark:border-gray-700">
                <h3 class="mb-6 text-lg font-semibold text-center text-gray-800 dark:text-gray-100">
                    👥 Statistik Penghuni
                </h3>

                @php
                    $penghuniOnsite = \App\Models\Penghuni::where('status', 'onsite')->count();
                    $penghuniOffsite = \App\Models\Penghuni::where('status', 'offsite')->count();
                    $totalPenghuni = $penghuniOnsite + $penghuniOffsite;
                    $persenOnsite = $totalPenghuni > 0 ? ($penghuniOnsite / $totalPenghuni) * 100 : 0;
                    $persenOffsite = $totalPenghuni > 0 ? ($penghuniOffsite / $totalPenghuni) * 100 : 0;
                @endphp

                <div class="flex justify-center gap-10">
                    <!-- Onsite -->
                    <div class="text-center">
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="54" stroke="#374151" stroke-width="10" fill="transparent"
                                    class="dark:stroke-gray-600" />
                                <circle cx="64" cy="64" r="54" stroke="#10b981" stroke-width="10"
                                    fill="transparent" stroke-dasharray="339.292"
                                    stroke-dashoffset="{{ 339.292 - (339.292 * $persenOnsite / 100) }}"
                                    stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-bold text-emerald-700 dark:text-emerald-400">
                                    {{ round($persenOnsite) }}%
                                </span>
                                <span class="text-xs text-gray-600 dark:text-gray-300">Onsite</span>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-400">{{ $penghuniOnsite }} Penghuni</p>
                    </div>

                    <!-- Offsite -->
                    <div class="text-center">
                        <div class="relative w-32 h-32">
                            <svg class="w-32 h-32 transform -rotate-90">
                                <circle cx="64" cy="64" r="54" stroke="#374151" stroke-width="10" fill="transparent"
                                    class="dark:stroke-gray-600" />
                                <circle cx="64" cy="64" r="54" stroke="#ef4444" stroke-width="10"
                                    fill="transparent" stroke-dasharray="339.292"
                                    stroke-dashoffset="{{ 339.292 - (339.292 * $persenOffsite / 100) }}"
                                    stroke-linecap="round" />
                            </svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center">
                                <span class="text-2xl font-bold text-red-700 dark:text-red-400">
                                    {{ round($persenOffsite) }}%
                                </span>
                                <span class="text-xs text-gray-600 dark:text-gray-300">Cuti</span>
                            </div>
                        </div>
                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-400">{{ $penghuniOffsite }} Penghuni</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
