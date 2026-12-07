<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIDASH') - Sistem Informasi Sampah Desa Pedurungan</title>

    <!-- Script Tema Gelap/Terang Instant -->
    <script>
        if (localStorage.getItem('sidash_theme') === 'dark' || (!('sidash_theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts & Tailwind CDN Fallback + FontAwesome Icons -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind = {
            config: {
                darkMode: 'class',
                theme: {
                    extend: {
                        fontFamily: {
                            sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                            mono: ['"JetBrains Mono"', 'monospace'],
                        }
                    }
                }
            }
        };
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="h-full text-slate-800 dark:text-zinc-100 antialiased bg-slate-100 dark:bg-zinc-950 transition-colors duration-200">

    <div class="min-h-full flex">
        <!-- Backdrop mobile overlay -->
        <div id="mobile-sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/60 backdrop-blur-sm z-40 hidden md:hidden transition-opacity"></div>

        <!-- FIXED LEFT SIDEBAR (Minimalist Black & White Theme) -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 md:w-72 bg-black text-white flex flex-col transition-transform duration-300 -translate-x-full md:translate-x-0 shadow-2xl border-r border-zinc-800">
            
            <!-- Logo & Brand Header with logo pedurungan.jpg -->
            <div class="h-20 flex items-center px-6 border-b border-zinc-800 bg-black">
                <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                    <img src="{{ asset('image/logo pedurungan.jpg') }}" alt="Logo Pedurungan" class="w-11 h-11 rounded-lg object-cover border border-zinc-700 shadow-md">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-xl font-black tracking-tight text-white group-hover:text-zinc-300 transition-colors">SIDASH</span>
                            <span class="text-[10px] font-bold px-1.5 py-0.5 rounded bg-zinc-800 text-white border border-zinc-700">DESA</span>
                        </div>
                        <p class="text-[11px] text-zinc-400 font-medium">Pedurungan Bersih</p>
                    </div>
                </a>
            </div>

            <!-- User Profile Snippet in Sidebar -->
            <div class="px-5 py-4 border-b border-zinc-800 bg-zinc-950/60">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-white text-black font-black flex items-center justify-center text-sm shadow-md shrink-0">
                        {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold text-white truncate">{{ Auth::user()->name }}</p>
                        <div class="flex items-center gap-1 mt-0.5">
                            @if(Auth::user()->role === 'admin')
                                <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-white text-black">
                                    <i class="fa-solid fa-shield-halved text-[9px] mr-1"></i> Admin Desa
                                </span>
                            @elseif(Auth::user()->role === 'petugas')
                                <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-zinc-800 text-zinc-200 border border-zinc-700">
                                    <i class="fa-solid fa-truck-pickup text-[9px] mr-1"></i> Petugas Lapangan
                                </span>
                            @else
                                <span class="inline-flex items-center text-[10px] font-bold px-2 py-0.5 rounded-full bg-zinc-800 text-zinc-300 border border-zinc-700">
                                    <i class="fa-solid fa-user text-[9px] mr-1"></i> Warga Desa
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dynamic Role-Based Navigation Menu (Monochrome Style) -->
            <div class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
                
                @if(Auth::user()->role === 'warga')
                    <!-- MENU WARGA -->
                    <div>
                        <p class="px-3 text-[11px] font-black uppercase tracking-wider text-zinc-400 mb-2">Layanan Warga</p>
                        <nav class="space-y-1">
                            <a href="{{ route('warga.schedules.index') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('warga.schedules.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-calendar-check text-base w-5 text-center"></i>
                                <span>Jadwal Pengambilan (16 RW)</span>
                            </a>

                            <a href="{{ route('warga.complaints.create') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('warga.complaints.create') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-triangle-exclamation text-base w-5 text-center"></i>
                                <span>Lapor Sampah Belum Diambil</span>
                            </a>

                            <a href="{{ route('warga.complaints.history') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('warga.complaints.history') || request()->routeIs('warga.complaints.show') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-clock-rotate-left text-base w-5 text-center"></i>
                                <span>Riwayat Pengaduan</span>
                            </a>

                            <a href="{{ route('warga.feedback.create') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('warga.feedback.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-comment-dots text-base w-5 text-center"></i>
                                <span>Kritik & Saran</span>
                            </a>
                        </nav>
                    </div>
                @endif

                @if(Auth::user()->role === 'admin')
                    <!-- MENU ADMIN PENGELOLA DESA -->
                    <div>
                        <p class="px-3 text-[11px] font-black uppercase tracking-wider text-zinc-400 mb-2">Panel Admin Desa</p>
                        <nav class="space-y-1">
                            <a href="{{ route('admin.dashboard') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.dashboard') || request()->routeIs('admin.complaints.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-chart-pie text-base w-5 text-center"></i>
                                <span>Kelola Pengaduan RW</span>
                            </a>

                            <a href="{{ route('admin.officers.index') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.officers.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-users-gear text-base w-5 text-center"></i>
                                <span>Kelola Petugas Lapangan</span>
                            </a>

                            <a href="{{ route('admin.schedules.index') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.schedules.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-calendar-days text-base w-5 text-center"></i>
                                <span>Jadwal Wilayah (16 RW)</span>
                            </a>

                            <a href="{{ route('admin.feedbacks.index') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('admin.feedbacks.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-inbox text-base w-5 text-center"></i>
                                <span>Kritik & Saran Masuk</span>
                            </a>
                        </nav>
                    </div>
                @endif

                @if(Auth::user()->role === 'petugas')
                    <!-- MENU PETUGAS LAPANGAN -->
                    <div>
                        <p class="px-3 text-[11px] font-black uppercase tracking-wider text-zinc-400 mb-2">Tugas Armada Lapangan</p>
                        <nav class="space-y-1">
                            <a href="{{ route('petugas.dashboard') }}" 
                               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition-all {{ request()->routeIs('petugas.dashboard') || request()->routeIs('petugas.tasks.*') ? 'bg-white text-black shadow-md font-black' : 'text-zinc-400 hover:bg-zinc-900 hover:text-white' }}">
                                <i class="fa-solid fa-list-check text-base w-5 text-center"></i>
                                <span>Daftar Tugas Sampah</span>
                            </a>
                        </nav>
                    </div>
                @endif

                <div class="pt-4 border-t border-zinc-800">
                    <p class="px-3 text-[11px] font-black uppercase tracking-wider text-zinc-400 mb-2">Informasi Publik</p>
                    <div class="px-3 py-3 rounded-xl bg-zinc-950 border border-zinc-800 text-xs text-zinc-400 leading-relaxed">
                        <div class="flex items-center gap-2 mb-1 text-white font-bold">
                            <i class="fa-solid fa-circle-info"></i>
                            <span>SIDASH Pedurungan</span>
                        </div>
                        Pelayanan kebersihan dan armada pengangkutan sampah desa terpadu.
                    </div>
                </div>

            </div>

            <!-- Footer Sidebar: Logout Button -->
            <div class="p-4 border-t border-zinc-800 bg-black">
                <form action="{{ route('logout') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin keluar dari akun?');">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2.5 px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white font-bold text-sm transition-all border border-zinc-700 shadow-sm">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>

        </aside>

        <!-- MAIN CONTENT WRAPPER -->
        <div class="flex-1 flex flex-col md:pl-72 min-w-0 min-h-screen">
            
            <!-- Top Navigation Bar -->
            <header class="h-20 bg-white dark:bg-zinc-900 border-b border-slate-200 dark:border-zinc-800 sticky top-0 z-30 flex items-center justify-between px-4 sm:px-8 shadow-xs transition-colors duration-200">
                <div class="flex items-center gap-3">
                    <button onclick="toggleMobileSidebar()" class="md:hidden p-2.5 rounded-lg text-slate-700 dark:text-zinc-300 hover:bg-slate-100 dark:hover:bg-zinc-800 focus:outline-none">
                        <i class="fa-solid fa-bars text-xl"></i>
                    </button>
                    <div>
                        <h1 class="text-lg sm:text-xl font-black text-slate-900 dark:text-white tracking-tight">@yield('page_title', 'Dashboard')</h1>
                        <p class="text-xs text-slate-500 dark:text-zinc-400 hidden sm:block">@yield('page_subtitle', 'Sistem Informasi Sampah Desa Pedurungan')</p>
                    </div>
                </div>

                <div class="flex items-center gap-2 sm:gap-4">
                    <!-- Toggle Mode Gelap / Terang -->
                    <button id="themeToggle" type="button" onclick="toggleTheme()" 
                            class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-zinc-700 bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-200 hover:bg-slate-200 dark:hover:bg-zinc-700 text-xs font-bold transition-all shadow-xs cursor-pointer"
                            title="Beralih Mode Gelap / Terang">
                        <i id="themeIcon" class="fa-solid fa-moon text-xs"></i>
                        <span id="themeText" class="hidden sm:inline text-[11px]">Mode Gelap</span>
                    </button>

                    <!-- Tanggal Hari Ini -->
                    <div class="hidden lg:flex items-center gap-2 px-3.5 py-1.5 rounded-lg bg-slate-100 dark:bg-zinc-800 border border-slate-200 dark:border-zinc-700 text-xs font-bold text-slate-700 dark:text-zinc-300">
                        <i class="fa-regular fa-calendar text-slate-500 dark:text-zinc-400"></i>
                        <span>{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                    </div>

                    <!-- Role Badge Indicator -->
                    <div class="flex items-center gap-2.5 pl-2 border-l border-slate-200 dark:border-zinc-800">
                        <div class="text-right hidden sm:block">
                            <p class="text-xs font-bold text-slate-900 dark:text-white">{{ Auth::user()->name }}</p>
                            <p class="text-[11px] text-slate-500 dark:text-zinc-400 font-medium">{{ Auth::user()->role_badge }}</p>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-slate-900 text-white dark:bg-white dark:text-black font-black flex items-center justify-center text-sm shadow-sm">
                            {{ strtoupper(substr(Auth::user()->name ?? 'U', 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Body Content -->
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-7xl w-full mx-auto">
                
                <!-- Flash Notification Messages -->
                @if(session('success'))
                    <div class="mb-6 p-4 rounded-xl bg-slate-900 dark:bg-zinc-900 text-white border border-slate-700 dark:border-zinc-700 flex items-start gap-3 shadow-md animate-fadeIn">
                        <div class="w-8 h-8 rounded-lg bg-white text-black flex items-center justify-center shrink-0 mt-0.5 font-black">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div class="flex-1 text-sm">
                            @if(str_starts_with(session('success'), 'Berhasil!'))
                                <p class="font-bold text-white text-sm">Berhasil!</p>
                                <p class="mt-0.5 text-zinc-300 leading-relaxed text-xs">{{ trim(substr(session('success'), 9)) }}</p>
                            @else
                                <p class="font-bold text-white text-sm">Berhasil!</p>
                                <p class="mt-0.5 text-zinc-300 leading-relaxed text-xs">{{ session('success') }}</p>
                            @endif
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-white p-1">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 rounded-xl bg-slate-900 dark:bg-zinc-900 text-white border border-rose-500/60 flex items-start gap-3 shadow-md">
                        <div class="w-8 h-8 rounded-lg bg-rose-500 text-white flex items-center justify-center shrink-0 mt-0.5 font-bold">
                            <i class="fa-solid fa-triangle-exclamation"></i>
                        </div>
                        <div class="flex-1 text-sm">
                            <p class="font-bold text-white">Perhatian / Gagal</p>
                            <p class="mt-0.5 text-zinc-300 leading-relaxed text-xs">{{ session('error') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-white p-1">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                @endif

                @if(session('warning'))
                    <div class="mb-6 p-4 rounded-xl bg-slate-900 dark:bg-zinc-900 text-white border border-slate-700 dark:border-zinc-700 flex items-start gap-3 shadow-sm">
                        <div class="w-8 h-8 rounded-lg bg-zinc-800 text-white flex items-center justify-center shrink-0 mt-0.5 font-bold">
                            <i class="fa-solid fa-circle-exclamation"></i>
                        </div>
                        <div class="flex-1 text-sm">
                            <p class="font-bold text-white">Pemberitahuan</p>
                            <p class="mt-0.5 text-zinc-300 leading-relaxed text-xs">{{ session('warning') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="text-zinc-400 hover:text-white p-1">
                            <i class="fa-solid fa-xmark text-sm"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 rounded-xl bg-slate-900 dark:bg-zinc-900 text-white border border-rose-500/50 shadow-sm">
                        <div class="flex items-center gap-2 mb-2 font-bold text-xs text-rose-400">
                            <i class="fa-solid fa-circle-xmark"></i>
                            <span>Terdapat kesalahan pada input yang Anda masukkan:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs text-zinc-300 space-y-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Yielded Content -->
                @yield('content')

            </main>

            <!-- Footer Persis Sesuai Permintaan -->
            <footer class="mt-auto py-6 px-8 border-t border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-900 text-center text-xs text-slate-600 dark:text-zinc-400 transition-colors duration-200">
                <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
                    <p>&copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.</p>
                    <p class="text-slate-900 dark:text-white font-bold">Desa Pedurungan Bersih & Teratur</p>
                </div>
            </footer>

        </div>
    </div>

    <!-- Mobile Drawer & Dark/Light Mode Scripts -->
    <script>
        function toggleMobileSidebar() {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('mobile-sidebar-backdrop');
            
            if (sidebar.classList.contains('-translate-x-full')) {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            }
        }

        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('sidash_theme', isDark ? 'dark' : 'light');
            updateThemeUI(isDark);
        }

        function updateThemeUI(isDark) {
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            if (icon) {
                icon.className = isDark ? 'fa-solid fa-sun text-amber-400' : 'fa-solid fa-moon text-slate-700';
            }
            if (text) {
                text.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            updateThemeUI(document.documentElement.classList.contains('dark'));
        });
    </script>
    @stack('scripts')
</body>
</html>
