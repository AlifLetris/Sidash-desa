<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Pengambilan Sampah 16 RW - SIDASH Desa Pedurungan</title>
    
    <!-- Script Tema Gelap/Terang Instant -->
    <script>
        if (localStorage.getItem('sidash_theme') === 'dark' || (!('sidash_theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts & Font Awesome -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Tailwind Configuration -->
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
        @media print {
            header, footer, .no-print { display: none !important; }
            body { background: white !important; color: black !important; }
            .printable-table { width: 100% !important; border-collapse: collapse !important; }
            .printable-table th, .printable-table td { border: 1px solid #333 !important; padding: 6px 8px !important; }
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-slate-50 dark:bg-zinc-950 text-slate-800 dark:text-zinc-100 antialiased selection:bg-slate-900 selection:text-white dark:selection:bg-white dark:selection:text-black transition-colors duration-200">

    <!-- Top Navbar -->
    <header class="border-b border-slate-200 dark:border-zinc-800 bg-white/90 dark:bg-zinc-950/90 backdrop-blur-md sticky top-0 z-40 transition-colors duration-200 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between gap-3">
            
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group">
                <img src="{{ asset('image/logo pedurungan.jpg') }}" alt="Logo Pedurungan" class="w-11 h-11 rounded-xl object-cover border border-slate-300 dark:border-zinc-700 shadow-sm group-hover:scale-105 transition-transform">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xl font-black tracking-tight text-zinc-900 dark:text-white transition-colors">SIDASH</span>
                        <span class="text-base sm:text-xl font-black tracking-tight text-zinc-900 dark:text-white transition-colors">PEDURUNGAN</span>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-zinc-400 font-medium">Sistem Informasi Sampah Desa</p>
                </div>
            </a>

            <div class="flex items-center gap-2 sm:gap-3">
                <a href="{{ route('landing') }}" class="px-3 sm:px-4 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-zinc-200 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-zinc-800 transition-colors">
                    <i class="fa-solid fa-house mr-1"></i> Beranda
                </a>

                <!-- Toggle Mode Gelap / Terang -->
                <button id="themeToggle" type="button" onclick="toggleTheme()" 
                        class="inline-flex items-center gap-2 px-3 py-2 rounded-xl border border-slate-300 dark:border-zinc-700 bg-slate-100 dark:bg-zinc-900 text-slate-700 dark:text-zinc-200 hover:bg-slate-200 dark:hover:bg-zinc-800 text-xs font-bold transition-all shadow-xs cursor-pointer"
                        title="Beralih Mode Gelap / Terang">
                    <i id="themeIcon" class="fa-solid fa-moon text-xs"></i>
                    <span id="themeText" class="hidden sm:inline text-[11px]">Mode Gelap</span>
                </button>

                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 sm:px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 font-extrabold text-xs shadow-sm transition-all">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 sm:px-4 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-zinc-200 hover:text-slate-900 dark:hover:text-white transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 sm:px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 font-extrabold text-xs shadow-sm transition-all">
                        Daftar Warga
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="flex-1 py-10 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Dokumen Laporan Jadwal 16 RW -->
        <div class="p-6 sm:p-8 rounded-2xl bg-white dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 mb-6 shadow-sm">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-md bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-300 text-xs font-bold border border-slate-200 dark:border-zinc-700 mb-2">
                        <i class="fa-solid fa-file-excel text-emerald-600 dark:text-emerald-400"></i> Laporan Jadwal Resmi Kebersihan Desa
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        Jadwal Pengangkutan Sampah Wilayah 16 RW
                    </h1>
                    <p class="text-xs sm:text-sm text-slate-500 dark:text-zinc-400 mt-1 max-w-3xl leading-relaxed">
                        Data jadwal operasional armada kebersihan di 16 Rukun Warga Kelurahan Pedurungan Kidul. Mohon tempatkan sampah di depan rumah 15 menit sebelum waktu kedatangan armada.
                    </p>
                </div>

                <div class="flex items-center gap-2 no-print shrink-0">
                    <button type="button" onclick="window.print()" 
                            class="px-4 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-slate-800 dark:text-zinc-200 border border-slate-300 dark:border-zinc-700 text-xs font-bold transition-all flex items-center gap-2 shadow-xs">
                        <i class="fa-solid fa-print"></i>
                        <span>Cetak / PDF</span>
                    </button>
                    <a href="{{ route('warga.complaints.create') }}" 
                       class="px-4 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 text-xs font-bold transition-all flex items-center gap-2 shadow-xs">
                        <i class="fa-solid fa-triangle-exclamation text-amber-400"></i>
                        <span>Lapor Sampah</span>
                    </a>
                </div>
            </div>
        </div>

        <!-- Filter & Search Bar -->
        <div class="bg-white dark:bg-zinc-900 p-4 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm mb-6 flex flex-col md:flex-row items-center justify-between gap-4 no-print">
            <form method="GET" action="{{ route('jadwal.public') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
                <div class="flex items-center gap-2">
                    <label for="rw" class="text-xs font-bold text-slate-700 dark:text-zinc-300 whitespace-nowrap">Filter RW:</label>
                    <select name="rw" id="rw" onchange="this.form.submit()" 
                            class="text-xs font-medium bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-700 rounded-xl px-3 py-2 text-slate-800 dark:text-zinc-200 focus:outline-none focus:ring-2 focus:ring-slate-800 dark:focus:ring-white">
                        <option value="">-- Semua RW (16 RW) --</option>
                        @foreach($allRws as $rw)
                            <option value="{{ $rw }}" {{ $selectedRw == $rw ? 'selected' : '' }}>RW {{ $rw }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <label for="day" class="text-xs font-bold text-slate-700 dark:text-zinc-300 whitespace-nowrap">Hari:</label>
                    <select name="day" id="day" onchange="this.form.submit()" 
                            class="text-xs font-medium bg-slate-50 dark:bg-zinc-950 border border-slate-300 dark:border-zinc-700 rounded-xl px-3 py-2 text-slate-800 dark:text-zinc-200 focus:outline-none focus:ring-2 focus:ring-slate-800 dark:focus:ring-white">
                        <option value="">-- Semua Hari --</option>
                        @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'] as $hari)
                            <option value="{{ $hari }}" {{ $selectedDay == $hari ? 'selected' : '' }}>{{ $hari }}</option>
                        @endforeach
                    </select>
                </div>

                @if($selectedRw || $selectedDay)
                    <a href="{{ route('jadwal.public') }}" class="text-xs font-semibold text-slate-500 hover:text-slate-900 dark:text-zinc-400 dark:hover:text-white px-2 py-1 underline">
                        Reset Filter
                    </a>
                @endif
            </form>

            <div class="text-xs text-slate-500 dark:text-zinc-400 font-medium">
                Menampilkan <span class="font-bold text-slate-900 dark:text-white">{{ $schedules->count() }}</span> Data Wilayah RW
            </div>
        </div>

        <!-- Tabel Data Formal Laporan Bersih (Format Excel / PDF) -->
        <div class="bg-white dark:bg-zinc-950 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="printable-table w-full text-left text-xs text-slate-700 dark:text-zinc-300 border-collapse">
                    <thead class="bg-slate-100 dark:bg-zinc-900 text-slate-800 dark:text-zinc-200 uppercase text-[11px] font-black border-b-2 border-slate-300 dark:border-zinc-700 tracking-wider">
                        <tr>
                            <th class="py-3.5 px-3 text-center w-12 border-r border-slate-200 dark:border-zinc-800">No</th>
                            <th class="py-3.5 px-4 border-r border-slate-200 dark:border-zinc-800">Wilayah RW / Dusun</th>
                            <th class="py-3.5 px-4 border-r border-slate-200 dark:border-zinc-800">Hari</th>
                            <th class="py-3.5 px-4 border-r border-slate-200 dark:border-zinc-800">Jam</th>
                            <th class="py-3.5 px-4 border-r border-slate-200 dark:border-zinc-800">Kategori Sampah</th>
                            <th class="py-3.5 px-4 border-r border-slate-200 dark:border-zinc-800">Armada</th>
                            <th class="py-3.5 px-4">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-zinc-800/80">
                        @forelse($schedules as $index => $s)
                            <tr class="hover:bg-blue-50/40 dark:hover:bg-zinc-800/40 transition-colors {{ $loop->even ? 'bg-slate-50/60 dark:bg-zinc-900/30' : 'bg-white dark:bg-zinc-950' }}">
                                <td class="py-3.5 px-3 text-center font-mono font-bold text-slate-500 dark:text-zinc-400 border-r border-slate-200 dark:border-zinc-800">
                                    {{ $index + 1 }}
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-white border-r border-slate-200 dark:border-zinc-800 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-slate-900 text-white dark:bg-white dark:text-black font-mono font-black flex items-center justify-center text-xs shrink-0">
                                            {{ $s->rw }}
                                        </span>
                                        <div>
                                            <span class="block font-extrabold text-slate-900 dark:text-white">RW {{ $s->rw }}</span>
                                            <span class="block text-[11px] font-medium text-slate-500 dark:text-zinc-400">{{ $s->area_name ?: 'Wilayah RW ' . $s->rw }}</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900 dark:text-zinc-100 border-r border-slate-200 dark:border-zinc-800 whitespace-nowrap">
                                    <i class="fa-regular fa-calendar-check text-slate-500 dark:text-zinc-400 mr-1.5"></i>
                                    {{ $s->days }}
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-700 dark:text-zinc-300 border-r border-slate-200 dark:border-zinc-800 whitespace-nowrap">
                                    <i class="fa-regular fa-clock text-slate-400 dark:text-zinc-500 mr-1.5"></i>
                                    {{ $s->time_slot }}
                                </td>
                                <td class="py-3.5 px-4 font-normal text-slate-700 dark:text-zinc-300 border-r border-slate-200 dark:border-zinc-800">
                                    {{ $s->waste_type }}
                                </td>
                                <td class="py-3.5 px-4 font-semibold text-slate-800 dark:text-zinc-200 border-r border-slate-200 dark:border-zinc-800 whitespace-nowrap">
                                    <i class="fa-solid fa-truck-pickup text-slate-500 dark:text-zinc-400 mr-1.5"></i>
                                    {{ $s->officer_name }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center gap-2">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 dark:bg-zinc-800 text-slate-700 dark:text-zinc-300 border border-slate-300 dark:border-zinc-700 whitespace-nowrap">
                                            {{ $s->status }}
                                        </span>
                                        @if($s->notes)
                                            <span class="text-[11px] text-slate-500 dark:text-zinc-400 italic">{{ $s->notes }}</span>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-500 dark:text-zinc-400 font-medium">
                                    Tidak ada jadwal yang cocok dengan kriteria filter yang Anda pilih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-4 bg-slate-50 dark:bg-zinc-900/60 border-t border-slate-200 dark:border-zinc-800 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 dark:text-zinc-400 gap-2">
                <div>
                    Dokumen Resmi Dinas Kebersihan & Pengangkutan Sampah Kelurahan Pedurungan Kidul.
                </div>
                <div class="text-[11px]">
                    Diperbarui secara berkala sesuai ketentuan Rukun Warga setempat.
                </div>
            </div>
        </div>

    </main>

    <!-- Footer Persis Sesuai Instruksi -->
    <footer class="py-6 border-t border-slate-200 dark:border-zinc-800 bg-white dark:bg-zinc-950 text-center text-xs text-slate-600 dark:text-zinc-400 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p>&copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.</p>
        </div>
    </footer>

    <!-- Script Sinkronisasi Dark/Light Mode -->
    <script>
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

</body>
</html>
