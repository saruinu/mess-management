<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mess Management System</title>
    @vite('resources/css/app.css')
    <script>
        // Inisialisasi tema dari localStorage
        if (localStorage.getItem('theme') === 'dark' ||
            (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>

<body class="flex min-h-screen text-gray-800 transition-colors duration-300 bg-gray-50 dark:bg-gray-900 dark:text-gray-100 font-inter">

    <!-- Sidebar -->
    <aside class="flex flex-col w-64 min-h-screen border-r shadow-lg bg-slate-950 border-slate-800 dark:bg-gray-950 dark:border-gray-800">
        <!-- Header -->
        <div class="flex items-center justify-center h-20 border-b border-slate-800 dark:border-gray-700">
            <h1 class="text-lg font-extrabold tracking-wide text-center text-white">
                ASTO <span class="text-amber-400">Mess System</span>
            </h1>
        </div>

        <!-- Navigasi -->
        <nav class="flex-1 p-5 space-y-1 text-sm font-medium">
            <a href="{{ route('dashboard') }}"
               class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200
                      hover:bg-slate-800 hover:text-amber-400
                      {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-amber-400 shadow-sm' : 'text-gray-300' }}">
                🏠 <span class="ml-3">Dashboard</span>
            </a>

            <a href="{{ route('mess.index') }}"
               class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200
                      hover:bg-slate-800 hover:text-amber-400
                      {{ request()->routeIs('mess.*') ? 'bg-slate-800 text-amber-400 shadow-sm' : 'text-gray-300' }}">
                🏢 <span class="ml-3">Mess</span>
            </a>

            <a href="{{ route('kamar.index') }}"
               class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200
                      hover:bg-slate-800 hover:text-amber-400
                      {{ request()->routeIs('kamar.*') ? 'bg-slate-800 text-amber-400 shadow-sm' : 'text-gray-300' }}">
                🛏️ <span class="ml-3">Kamar</span>
            </a>

            <a href="{{ route('penghuni.index') }}"
               class="flex items-center px-4 py-2.5 rounded-xl transition-all duration-200
                      hover:bg-slate-800 hover:text-amber-400
                      {{ request()->routeIs('penghuni.*') ? 'bg-slate-800 text-amber-400 shadow-sm' : 'text-gray-300' }}">
                👥 <span class="ml-3">Penghuni</span>
            </a>
        </nav>

        <!-- Footer -->
        <div class="p-5 border-t border-slate-800 dark:border-gray-700">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="flex items-center w-full px-4 py-2.5 text-sm font-semibold text-gray-300 rounded-xl transition-all duration-200 hover:bg-slate-800 hover:text-amber-400">
                    🚪 <span class="ml-3">Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Konten Utama -->
    <main class="flex flex-col flex-1 overflow-y-auto transition-colors duration-300">
        <!-- Navbar atas -->
        <header class="sticky top-0 z-20 flex items-center justify-between px-8 py-4 border-b shadow-sm bg-white/70 backdrop-blur-md dark:bg-gray-900/80 dark:border-gray-800">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100">
                {{ Str::title(Str::before(Route::currentRouteName(), '.')) }}
            </h2>


            <!-- Tombol Toggle Tema -->
            <button id="theme-toggle"
                    class="flex items-center px-4 py-2 text-sm font-semibold text-gray-700 transition-all duration-300 bg-gray-100 dark:text-gray-200 dark:bg-gray-800 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-700">
                <span id="theme-icon">🌙</span>
                <span class="hidden ml-2 sm:inline">Ganti Tema</span>
            </button>
        </header>

        <!-- Isi halaman -->
        <div class="flex-1 w-full p-8 mx-auto max-w-7xl">
            {{ $slot }}
        </div>
    </main>

    <!-- Script Toggle Dark/Light -->
    <script>
        const themeToggle = document.getElementById('theme-toggle');
        const themeIcon = document.getElementById('theme-icon');

        // Sinkronisasi ikon saat halaman dimuat
        const isDark = document.documentElement.classList.contains('dark');
        themeIcon.textContent = isDark ? '☀️' : '🌙';

        themeToggle.addEventListener('click', () => {
            const html = document.documentElement;
            const darkMode = html.classList.toggle('dark');
            localStorage.setItem('theme', darkMode ? 'dark' : 'light');
            themeIcon.textContent = darkMode ? '☀️' : '🌙';
        });
    </script>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const html = document.documentElement;
            const toggleBtn = document.getElementById('themeToggle');

            // Efek fade-in setiap kali tema diganti
            function fadeTransition() {
                document.body.classList.add('theme-fade');
                setTimeout(() => {
                    document.body.classList.remove('theme-fade');
                }, 300);
            }

            // Aktifkan toggle dark/light mode
            toggleBtn?.addEventListener('click', () => {
                html.classList.toggle('dark');
                fadeTransition();
                localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            });

            // Simpan preferensi user
            if (localStorage.getItem('theme') === 'dark') {
                html.classList.add('dark');
            }
        });

        // Efek CSS tambahan untuk fade animasi
        const style = document.createElement('style');
        style.innerHTML = `
            .theme-fade {
                opacity: 0;
                transition: opacity 0.3s ease;
            }
            body.theme-fade {
                opacity: 1;
            }
        `;
        document.head.appendChild(style);
    </script>


</body>
</html>
