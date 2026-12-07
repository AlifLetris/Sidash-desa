<!DOCTYPE html>
<html lang="id" class="h-full scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDASH - Sistem Informasi Sampah Desa Pedurungan</title>

    <!-- Script Inisialisasi Tema Gelap / Terang (Mencegah Flashing Warna) -->
    <script>
        (function() {
            const stored = localStorage.getItem('sidash_theme');
            if (stored === 'dark' || (!stored && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        })();
    </script>

    <!-- Google Fonts & Font Awesome Icons -->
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

    <!-- Alpine.js 3 (Framework Reaktif untuk Pencarian Real-Time & Komponen Interaktif) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
        @media print {
            header, footer, .no-print { display: none !important; }
            #jadwal { padding: 0 !important; background: white !important; }
            .printable-table { width: 100% !important; border-collapse: collapse !important; color: black !important; }
            .printable-table th, .printable-table td { border: 1px solid #333 !important; padding: 6px 8px !important; }
            tr.schedule-row.print-include { display: table-row !important; }
        }
    </style>
</head>
<body class="min-h-full flex flex-col bg-slate-100 dark:bg-zinc-950 text-slate-800 dark:text-zinc-100 antialiased selection:bg-emerald-500 selection:text-white transition-colors duration-200">

    <!-- 1. FIXED TOP NAVBAR (SELALU MENEMPEL DI ATAS LAYAR DENGAN LATAR BELAKANG ELEGAN) -->
    <header id="mainNavbar" class="fixed top-0 left-0 right-0 z-50 h-20 border-b border-slate-200/80 dark:border-white/10 bg-white/90 dark:bg-slate-950/90 backdrop-blur-md shadow-xs transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full flex items-center justify-between gap-3">
            
            <!-- Logo Desa & Brand Header -->
            <a href="{{ route('landing') }}" class="flex items-center gap-3 group shrink-0">
                <img src="{{ asset('image/logo pedurungan.jpg') }}" alt="Logo Desa Pedurungan" 
                     class="w-11 h-11 rounded-xl object-cover border border-slate-300 dark:border-white/30 shadow-sm group-hover:scale-105 transition-transform">
                <div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-xl font-black tracking-tight text-zinc-900 dark:text-white transition-colors">SIDASH</span>
                        <span class="text-base sm:text-xl font-black tracking-tight text-zinc-900 dark:text-white transition-colors">PEDURUNGAN</span>
                    </div>
                    <p class="text-[11px] text-slate-500 dark:text-slate-400 font-medium">Sistem Informasi Sampah Desa</p>
                </div>
            </a>

            <!-- Navigasi Menu Navbar Presisi (Smooth Scroll ke Section) -->
            <div class="flex items-center gap-2 sm:gap-3">
                
                <!-- Menu Smooth Scroll ke Tabel Jadwal 16 RW -->
                <a href="#jadwal" class="nav-smooth-link px-3.5 sm:px-4 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-slate-950 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 transition-all flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-calendar-days text-sm text-emerald-600 dark:text-emerald-400"></i>
                    <span class="hidden sm:inline">Jadwal Pengambilan</span>
                    <span class="sm:hidden">Jadwal</span>
                </a>

                <!-- Menu Smooth Scroll ke Section Edukasi Sampah -->
                <a href="#edukasi" class="nav-smooth-link hidden md:flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-slate-950 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 transition-all cursor-pointer">
                    <i class="fa-solid fa-book-open-reader text-sm text-emerald-600 dark:text-emerald-400"></i>
                    <span>Edukasi Sampah</span>
                </a>

                <!-- 2. TOMBOL TOGGLE MODE GELAP / TERANG (DARK / LIGHT MODE) AKTIF & INTERAKTIF -->
                <button id="themeToggle" type="button" onclick="toggleTheme()" 
                        class="inline-flex items-center gap-2 px-3 py-1.5 rounded-xl border border-slate-300 dark:border-white/20 bg-slate-100 dark:bg-white/10 hover:bg-slate-200 dark:hover:bg-white/20 text-slate-800 dark:text-white backdrop-blur-md text-xs font-bold transition-all shadow-xs cursor-pointer"
                        title="Beralih Mode Gelap / Terang" aria-label="Beralih Mode Gelap / Terang">
                    <i id="themeIcon" class="fa-solid fa-moon text-xs text-slate-700 dark:text-amber-300"></i>
                    <span id="themeText" class="hidden sm:inline text-[11px]">Mode Gelap</span>
                </button>

                <!-- Tombol Masuk / Dashboard -->
                @auth
                    <a href="{{ route('dashboard') }}" class="px-4 sm:px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-extrabold text-xs shadow-md transition-all transform hover:-translate-y-0.5">
                        <i class="fa-solid fa-gauge-high mr-1"></i> Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 sm:px-4 py-2 rounded-xl text-xs font-bold text-slate-700 dark:text-slate-200 hover:text-slate-950 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-white/10 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-4 sm:px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white dark:bg-white dark:text-slate-950 dark:hover:bg-slate-100 font-extrabold text-xs shadow-sm transition-all transform hover:-translate-y-0.5">
                        Daftar Warga
                    </a>
                @endauth

            </div>
        </div>
    </header>

    <!-- HERO SECTION DENGAN FOTO BACKGROUND DESA & OVERLAY TRANSPARAN (BERSIH TANPA KOTAK STATISTIK) -->
    <section class="relative min-h-[85vh] pt-20 flex flex-col justify-center overflow-hidden bg-slate-950">
        
        <!-- Foto Latar Belakang Desa (background.jpg) -->
        <div class="absolute inset-0 z-0 bg-cover bg-center bg-no-repeat" 
             style="background-image: url('{{ asset('image/background.jpg') }}'); background-attachment: fixed;"></div>
        
        <!-- Overlay Gradasi Gelap Transparan: Foto Desa Tampak Jelas, Hidup & Estetik -->
        <div class="absolute inset-0 z-0 bg-gradient-to-b from-slate-950/75 via-slate-950/45 to-slate-950/90 pointer-events-none"></div>

        <!-- Hero Content Bersih Langsung Menampakkan Foto Desa & Tombol Aksi Utama -->
        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 text-center flex flex-col justify-center items-center">
            
            <!-- Judul Utama Hero -->
            <h1 class="text-3xl sm:text-5xl lg:text-6xl font-black text-white tracking-tight leading-tight max-w-4xl mx-auto drop-shadow-md">
                Wujudkan Desa Pedurungan Bersih, Asri & Bebas Tumpukan Sampah
            </h1>

            <!-- Subjudul Deskriptif Kontras Tinggi -->
            <p class="mt-5 text-sm sm:text-base lg:text-lg text-slate-100 font-medium max-w-2xl mx-auto leading-relaxed drop-shadow-sm">
                Pantau <strong class="text-white underline decoration-emerald-400 decoration-2 underline-offset-4">Jadwal Pengambilan Sampah 16 RW</strong> secara terbuka, ikuti tata tertib pemilahan dari rumah tangga, dan laporkan keluhan sampah terlewat langsung ke armada desa.
            </p>

            <!-- Tombol Aksi Utama (CTA Buttons) -->
            <div class="mt-8 flex flex-wrap items-center justify-center gap-3 sm:gap-4 no-print">
                <a href="#jadwal" class="nav-smooth-link px-7 sm:px-8 py-3.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-black text-sm shadow-xl shadow-emerald-500/25 transition-all transform hover:-translate-y-0.5 flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-table-list"></i>
                    <span>Lihat Jadwal 16 RW</span>
                </a>
                <a href="{{ route('warga.complaints.create') }}" class="px-7 sm:px-8 py-3.5 rounded-xl bg-white/15 hover:bg-white/25 text-white font-bold text-sm border border-white/30 backdrop-blur-md shadow-lg transition-all flex items-center gap-2">
                    <i class="fa-solid fa-triangle-exclamation text-amber-300"></i>
                    <span>Lapor Sampah Terlewat</span>
                </a>
                <a href="#edukasi" class="nav-smooth-link px-6 sm:px-7 py-3.5 rounded-xl bg-black/40 hover:bg-black/60 text-slate-200 hover:text-white font-bold text-sm border border-white/20 backdrop-blur-md transition-all cursor-pointer">
                    <i class="fa-solid fa-book-open-reader mr-1.5"></i> Edukasi Sampah
                </a>
            </div>

        </div>

    </section>

    <!-- MAIN CONTENT SECTIONS -->
    <main class="flex-1">

        <!-- 1. TABEL JADWAL PENGAMBILAN 16 RW (GAYA LAPORAN RESMI, FILTER HARI, PENCARIAN & PAGINATION RINGKAS) -->
        <section id="jadwal" 
                 x-data="scheduleTable()"
                 class="scroll-mt-24 py-14 sm:py-16 bg-slate-50 dark:bg-zinc-900/90 border-t border-b border-slate-200 dark:border-zinc-800 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header Dokumen Laporan Jadwal & Bar Kontrol Atas -->
                <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5 mb-5">
                    <div>
                        <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-emerald-50 dark:bg-emerald-950/50 text-emerald-700 dark:text-emerald-300 text-xs font-bold border border-emerald-200 dark:border-emerald-800/50 mb-3">
                            <i class="fa-regular fa-file-lines text-emerald-600 dark:text-emerald-400"></i> Lembar Data Operasional Resmi
                        </div>
                        <h2 class="text-2xl sm:text-3xl lg:text-4xl font-black text-slate-900 dark:text-white tracking-tight leading-tight">
                            Jadwal Pengambilan Sampah 16 RW Desa Pedurungan
                        </h2>
                        <p class="text-xs sm:text-sm text-slate-600 dark:text-zinc-400 mt-1.5 max-w-2xl">
                            Format laporan tabel resmi operasional armada pengangkut sampah di seluruh wilayah Rukun Warga (RW 01 s.d. RW 16).
                        </p>
                    </div>

                    <!-- Bar Pencarian Cerdas, Cetak / PDF & Halaman Penuh -->
                    <div class="flex flex-wrap items-center gap-2.5 no-print shrink-0">
                        <div class="relative w-full sm:w-64">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-xs text-slate-400"></i>
                            <input type="text" 
                                   id="scheduleSearch" 
                                   x-model="search"
                                   placeholder="Cari RW (contoh: 3, 03, RW 3)..." 
                                   class="w-full pl-9 pr-8 py-2.5 bg-white dark:bg-zinc-950 border border-slate-300 dark:border-zinc-700 rounded-xl text-xs text-slate-800 dark:text-zinc-200 placeholder-slate-400 dark:placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-emerald-600 shadow-xs">
                            <button type="button" 
                                    x-show="search && search.length > 0" 
                                    x-cloak
                                    @click="search = ''" 
                                    class="absolute right-2.5 top-2.5 text-slate-400 hover:text-slate-600 dark:hover:text-zinc-200 text-xs cursor-pointer" 
                                    title="Hapus pencarian">
                                <i class="fa-solid fa-circle-xmark"></i>
                            </button>
                        </div>

                        <button type="button" onclick="window.print()" 
                                class="px-4 py-2.5 rounded-xl bg-white hover:bg-slate-100 dark:bg-zinc-900 dark:hover:bg-zinc-800 text-slate-800 dark:text-zinc-200 border border-slate-300 dark:border-zinc-700 text-xs font-bold transition-all flex items-center gap-1.5 shadow-xs cursor-pointer"
                                title="Cetak Jadwal Laporan">
                            <i class="fa-solid fa-print"></i>
                            <span>Cetak / PDF</span>
                        </button>

                        <a href="{{ route('jadwal.public') }}" class="px-4 py-2.5 rounded-xl bg-emerald-900 hover:bg-emerald-800 text-white dark:bg-emerald-700 dark:hover:bg-emerald-600 text-xs font-bold transition-all flex items-center gap-1.5 shadow-xs">
                            <i class="fa-solid fa-up-right-from-square"></i>
                            <span>Halaman Penuh</span>
                        </a>
                    </div>
                </div>

                <!-- Baris Filter Hari Operasional -->
                <div class="flex flex-wrap items-center gap-2 mb-6 no-print">
                    <button type="button"
                            @click="dayFilter = 'all'"
                            :class="dayFilter === 'all' ? 'bg-emerald-900 text-white border-emerald-900 dark:bg-emerald-700 dark:border-emerald-700 shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-700 border-slate-300 dark:bg-zinc-900 dark:hover:bg-zinc-800 dark:text-zinc-300 dark:border-zinc-700'"
                            class="px-4 py-2 rounded-full border text-xs font-bold transition-all cursor-pointer">
                        Semua RW ({{ $schedules->count() }})
                    </button>
                    <button type="button"
                            @click="dayFilter = 'Senin & Kamis'"
                            :class="dayFilter === 'Senin & Kamis' ? 'bg-emerald-900 text-white border-emerald-900 dark:bg-emerald-700 dark:border-emerald-700 shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-700 border-slate-300 dark:bg-zinc-900 dark:hover:bg-zinc-800 dark:text-zinc-300 dark:border-zinc-700'"
                            class="px-4 py-2 rounded-full border text-xs font-bold transition-all cursor-pointer">
                        Senin &amp; Kamis
                    </button>
                    <button type="button"
                            @click="dayFilter = 'Selasa & Jumat'"
                            :class="dayFilter === 'Selasa & Jumat' ? 'bg-emerald-900 text-white border-emerald-900 dark:bg-emerald-700 dark:border-emerald-700 shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-700 border-slate-300 dark:bg-zinc-900 dark:hover:bg-zinc-800 dark:text-zinc-300 dark:border-zinc-700'"
                            class="px-4 py-2 rounded-full border text-xs font-bold transition-all cursor-pointer">
                        Selasa &amp; Jumat
                    </button>
                    <button type="button"
                            @click="dayFilter = 'Rabu & Sabtu'"
                            :class="dayFilter === 'Rabu & Sabtu' ? 'bg-emerald-900 text-white border-emerald-900 dark:bg-emerald-700 dark:border-emerald-700 shadow-xs' : 'bg-white hover:bg-slate-100 text-slate-700 border-slate-300 dark:bg-zinc-900 dark:hover:bg-zinc-800 dark:text-zinc-300 dark:border-zinc-700'"
                            class="px-4 py-2 rounded-full border text-xs font-bold transition-all cursor-pointer">
                        Rabu &amp; Sabtu
                    </button>
                </div>

                <!-- Container Tabel Data Formal Bersih -->
                <div class="bg-white dark:bg-zinc-950 rounded-2xl border border-slate-200 dark:border-zinc-800 shadow-sm overflow-hidden">
                    <div class="overflow-x-auto">
                        <table class="printable-table w-full text-left text-xs text-slate-700 dark:text-zinc-300 border-collapse">
                            <thead class="bg-slate-50/90 dark:bg-zinc-900 text-slate-500 dark:text-zinc-400 uppercase text-[11px] font-bold border-b border-slate-200 dark:border-zinc-800 tracking-wider">
                                <tr>
                                    <th class="py-3.5 px-4 text-center w-14">No</th>
                                    <th class="py-3.5 px-4">Wilayah RW</th>
                                    <th class="py-3.5 px-4">Hari</th>
                                    <th class="py-3.5 px-4">Jam</th>
                                    <th class="py-3.5 px-4">Kategori</th>
                                    <th class="py-3.5 px-4">Armada</th>
                                </tr>
                            </thead>
                            <tbody id="scheduleTableBody" class="divide-y divide-slate-200/80 dark:divide-zinc-800/80">
                                @forelse($schedules as $index => $s)
                                    @php
                                        $rwNumber = (int)$s->rw;
                                        $rwPadded = str_pad($rwNumber, 2, '0', STR_PAD_LEFT);
                                        $searchKeywords = strtolower(implode(' ', array_filter([
                                            $rwPadded,
                                            (string)$rwNumber,
                                            'rw ' . $rwNumber,
                                            'rw ' . $rwPadded,
                                            'rw' . $rwNumber,
                                            'rw' . $rwPadded,
                                            $s->area_name,
                                            $s->days,
                                            $s->time_slot,
                                            $s->waste_type,
                                            $s->officer_name,
                                            $s->status,
                                            $s->notes
                                        ])));
                                    @endphp
                                    <tr class="schedule-row hover:bg-emerald-50/40 dark:hover:bg-zinc-900/60 transition-colors bg-white dark:bg-zinc-950"
                                        x-show="isRowVisible({{ $rwNumber }})"
                                        :class="{ 'print-include': matchesFilterByRw({{ $rwNumber }}) }"
                                        data-rw="{{ $rwPadded }}"
                                        data-rw-int="{{ $rwNumber }}"
                                        data-days="{{ strtolower($s->days) }}"
                                        data-search="{{ $searchKeywords }}">
                                        
                                        <!-- Kolom 1: No -->
                                        <td class="py-4 px-4 text-center font-mono font-semibold text-slate-500 dark:text-zinc-400">
                                            {{ $index + 1 }}
                                        </td>

                                        <!-- Kolom 2: Wilayah RW (Badge Hijau Tua + Nama RW & Dusun) -->
                                        <td class="py-4 px-4">
                                            <div class="flex items-center gap-3 min-w-[200px]">
                                                <span class="w-9 h-9 rounded-lg bg-emerald-900 dark:bg-emerald-700 text-white font-mono font-black flex items-center justify-center text-xs shrink-0 shadow-xs">
                                                    {{ $rwPadded }}
                                                </span>
                                                <div>
                                                    <span class="block font-extrabold text-sm text-slate-900 dark:text-white">RW {{ $rwPadded }}</span>
                                                    <span class="block text-[11px] font-medium text-slate-500 dark:text-zinc-400 leading-snug">{{ $s->area_name ?: 'Wilayah RW ' . $rwPadded }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <!-- Kolom 3: Hari -->
                                        <td class="py-4 px-4 font-bold text-slate-800 dark:text-zinc-100 whitespace-nowrap">
                                            <i class="fa-regular fa-calendar-check text-emerald-700 dark:text-emerald-400 mr-1.5"></i>
                                            <span>{{ $s->days }}</span>
                                        </td>

                                        <!-- Kolom 4: Jam -->
                                        <td class="py-4 px-4 font-medium text-slate-700 dark:text-zinc-300 whitespace-nowrap">
                                            <i class="fa-regular fa-clock text-slate-400 dark:text-zinc-500 mr-1.5"></i>
                                            <span class="font-mono text-xs">{{ $s->time_slot }}</span>
                                        </td>

                                        <!-- Kolom 5: Kategori -->
                                        <td class="py-4 px-4 font-medium text-slate-600 dark:text-zinc-300 min-w-[180px]">
                                            {{ $s->waste_type }}
                                        </td>

                                        <!-- Kolom 6: Armada (Pill Hijau Muda + Ikon Truk) -->
                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 border border-emerald-200/80 dark:border-emerald-800/50 text-[11px] font-bold whitespace-nowrap">
                                                <i class="fa-solid fa-truck-pickup text-emerald-700 dark:text-emerald-400"></i>
                                                <span>{{ $s->officer_name }}</span>
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-500 dark:text-zinc-400">
                                            Data jadwal pengambilan sampah belum tersedia.
                                        </td>
                                    </tr>
                                @endforelse

                                <!-- Baris Notifikasi Pencarian Tidak Ditemukan -->
                                <tr id="searchEmptyRow" 
                                    x-show="!hasResults()" 
                                    x-cloak 
                                    style="display: none;">
                                    <td colspan="6" class="py-12 text-center text-slate-500 dark:text-zinc-400">
                                        <i class="fa-solid fa-magnifying-glass text-2xl mb-2 block text-slate-300 dark:text-zinc-600"></i>
                                        <p class="font-bold text-xs text-slate-700 dark:text-zinc-300">Data jadwal tidak ditemukan untuk filter atau kata kunci tersebut.</p>
                                        <p class="text-[11px] text-slate-400 mt-1">Coba cari dengan nomor RW (contoh: "3", "03", "RW 3") atau ubah filter hari.</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Footer Tabel & Pagination Ringkas -->
                    <div class="px-4 py-3.5 bg-slate-50/90 dark:bg-zinc-900/60 border-t border-slate-200 dark:border-zinc-800 flex flex-col sm:flex-row items-center justify-between text-xs text-slate-500 dark:text-zinc-400 gap-3 no-print">
                        <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2 text-center sm:text-left">
                            <span>
                                Menampilkan <strong class="text-slate-800 dark:text-zinc-200" x-text="displayedCount()"></strong> dari <strong class="text-slate-800 dark:text-zinc-200" x-text="filteredItems().length"></strong> RW terdaftar (RW 01 - RW 16)
                            </span>
                            <button type="button"
                                    x-show="filteredItems().length > perPage"
                                    x-cloak
                                    @click="toggleShowAll()"
                                    class="text-emerald-700 dark:text-emerald-400 hover:underline font-bold cursor-pointer"
                                    x-text="showAll ? 'Ringkas (6/Halaman)' : 'Lihat Semua Jadwal'">
                            </button>
                        </div>

                        <!-- Tombol Pagination -->
                        <div class="flex items-center gap-1.5" x-show="!showAll && totalPages() > 1" x-cloak>
                            <button type="button"
                                    @click="prevPage()"
                                    :disabled="currentPage === 1"
                                    :class="currentPage === 1 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-zinc-800 cursor-pointer'"
                                    class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-slate-700 dark:text-zinc-300 font-semibold transition-colors">
                                Sebelumnya
                            </button>

                            <template x-for="page in totalPages()" :key="page">
                                <button type="button"
                                        @click="currentPage = page"
                                        :class="currentPage === page ? 'bg-emerald-900 text-white border-emerald-900 dark:bg-emerald-700 dark:border-emerald-700 font-bold' : 'bg-white dark:bg-zinc-900 text-slate-700 dark:text-zinc-300 border-slate-300 dark:border-zinc-700 hover:bg-slate-100 dark:hover:bg-zinc-800'"
                                        class="w-8 h-8 rounded-lg border text-xs transition-colors cursor-pointer flex items-center justify-center"
                                        x-text="page">
                                </button>
                            </template>

                            <button type="button"
                                    @click="nextPage()"
                                    :disabled="currentPage >= totalPages()"
                                    :class="currentPage >= totalPages() ? 'opacity-50 cursor-not-allowed' : 'hover:bg-slate-100 dark:hover:bg-zinc-800 cursor-pointer'"
                                    class="px-3 py-1.5 rounded-lg border border-slate-300 dark:border-zinc-700 bg-white dark:bg-zinc-900 text-slate-700 dark:text-zinc-300 font-semibold transition-colors">
                                Berikutnya
                            </button>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- 3. SECTION PANDUAN & HIMBAUAN WARGA DESA (AUTENTIK & MEMBUMI ALA SURAT EDARAN DESA) -->
        <section id="edukasi" class="scroll-mt-24 py-16 bg-white dark:bg-zinc-950 transition-colors duration-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                
                <!-- Header Pengumuman Resmi Kantor Kelurahan -->
                <div class="text-center max-w-3xl mx-auto mb-12">
                    <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 text-xs font-bold border border-emerald-200 dark:border-emerald-800/50 shadow-xs mb-3">
                        <i class="fa-solid fa-bullhorn text-emerald-600 dark:text-emerald-400"></i> Warta Warga & Kebersihan Lingkungan
                    </span>
                    <h2 class="text-2xl sm:text-3xl font-black text-slate-900 dark:text-white tracking-tight">
                        Himbauan Bersama Kebersihan Lingkungan Desa Pedurungan
                    </h2>
                    <p class="text-xs sm:text-sm text-slate-600 dark:text-zinc-400 mt-2 leading-relaxed">
                        Surat panduan tata kelola sampah rumah tangga bagi seluruh warga RW 01 s.d. RW 16 Kelurahan Pedurungan Kidul untuk mewujudkan pemukiman yang bersih, tertib, dan sehat.
                    </p>
                </div>

                <!-- 3 Kartu Panduan Warga Membumi & Rapi dengan Animasi Hover Halus -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Kartu 1: Pemilahan Sampah Rumah Tangga -->
                    <div class="group p-6 rounded-2xl bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm hover:-translate-y-1.5 hover:shadow-lg hover:border-emerald-400 dark:hover:border-emerald-600 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 flex items-center justify-center text-xl mb-4 font-black border border-emerald-200 dark:border-emerald-800/50 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                                <i class="fa-solid fa-trash-can"></i>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                                1. Pemilahan Sampah Dapur & Kering
                            </h3>
                            <p class="text-xs text-slate-600 dark:text-zinc-400 leading-relaxed mb-4">
                                Bapak/Ibu warga dimohon membiasakan memilah sampah sejak dari dapur rumah tangga:
                            </p>
                            
                            <ul class="space-y-3 text-xs text-slate-700 dark:text-zinc-300">
                                <li class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 mt-1.5 shrink-0"></span>
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">Sampah Dapur / Basah (Organik):</strong> Sisa masakan, sayuran, sisa nasi, dan daun pekarangan. Dikumpulkan untuk bahan pupuk kompos kelompok tani atau pakan maggot warga.
                                    </div>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-sky-500 mt-1.5 shrink-0"></span>
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">Sampah Kering / Rongsok (Anorganik):</strong> Kardus, botol plastik, gelas mineral, kaleng, dan kertas. Simpan dalam kondisi kering untuk disetor ke Bank Sampah RW.
                                    </div>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <span class="w-2 h-2 rounded-full bg-rose-500 mt-1.5 shrink-0"></span>
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">Sampah Khusus & Residu:</strong> Popok bayi, pembalut, pecahan beling, dan baterai bekas. Wajib dibungkus plastik rapat agar tidak melukai petugas kebersihan saat diangkut.
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Kartu 2: Ketertiban Jadwal & Larangan Membuang Liar -->
                    <div class="group p-6 rounded-2xl bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm hover:-translate-y-1.5 hover:shadow-lg hover:border-emerald-400 dark:hover:border-emerald-600 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-950/60 text-amber-800 dark:text-amber-300 flex items-center justify-center text-xl mb-4 font-black border border-amber-200 dark:border-amber-800/50 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                                <i class="fa-solid fa-clock"></i>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                                2. Tertib Jadwal & Larangan Buang Liar
                            </h3>
                            <p class="text-xs text-slate-600 dark:text-zinc-400 leading-relaxed mb-4">
                                Demi kenyamanan bersama dan menghindari bau menyengat serta genangan air:
                            </p>
                            
                            <ul class="space-y-3 text-xs text-slate-700 dark:text-zinc-300">
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1 shrink-0"></i>
                                    <span><strong>Waktu Mengeluarkan Sampah:</strong> Letakkan kantong sampah di depan pagar rumah 15–30 menit sebelum armada Tossa tiba sesuai jadwal hari RW Anda.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400 mt-1 shrink-0"></i>
                                    <span><strong>Wadah Sampah Tertutup:</strong> Gunakan kantong tebal atau tong sampah tertutup agar tidak diacak-acak hewan liar sebelum armada lewat.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-xmark text-rose-500 mt-1 shrink-0"></i>
                                    <span><strong>Dilarang Buang di Selokan / Kali:</strong> Menimbulkan endapan lumpur, banjir luapan saat musim hujan, dan sarang nyamuk demam berdarah.</span>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-circle-xmark text-rose-500 mt-1 shrink-0"></i>
                                    <span><strong>Dilarang Membakar Sampah:</strong> Asap pembakaran mengganggu tetangga dan membahayakan kesehatan pernapasan balita serta lansia.</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <!-- Kartu 3: Jalur Cepat Pelaporan SIDASH & Bank Sampah RW -->
                    <div class="group p-6 rounded-2xl bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm hover:-translate-y-1.5 hover:shadow-lg hover:border-emerald-400 dark:hover:border-emerald-600 transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="w-12 h-12 rounded-xl bg-sky-100 dark:bg-sky-950/60 text-sky-800 dark:text-sky-300 flex items-center justify-center text-xl mb-4 font-black border border-sky-200 dark:border-sky-800/50 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                                <i class="fa-solid fa-handshake-angle"></i>
                            </div>
                            <h3 class="text-base font-bold text-slate-900 dark:text-white mb-2">
                                3. Lapor Cepat SIDASH & Bank Sampah
                            </h3>
                            <p class="text-xs text-slate-600 dark:text-zinc-400 leading-relaxed mb-4">
                                Sinergi antara warga desa, pengurus RT/RW, dan armada kebersihan kelurahan:
                            </p>
                            
                            <ul class="space-y-3 text-xs text-slate-700 dark:text-zinc-300">
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-mobile-screen-button text-sky-600 dark:text-sky-400 mt-1 shrink-0"></i>
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">Lapor Mandiri via SIDASH:</strong> Jika sampah di jadwal wilayah Anda belum terangkut atau ada tumpukan liar, ambil foto dan kirim laporan agar armada segera ditugaskan.
                                    </div>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-piggy-bank text-emerald-600 dark:text-emerald-400 mt-1 shrink-0"></i>
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">Bank Sampah Berkah Pedurungan:</strong> Dapatkan uang tabungan warga dari botol plastik, kardus, dan kaleng bekas yang disetor rutin di balai RW.
                                    </div>
                                </li>
                                <li class="flex items-start gap-2.5">
                                    <i class="fa-solid fa-users text-amber-600 dark:text-amber-400 mt-1 shrink-0"></i>
                                    <div>
                                        <strong class="text-slate-900 dark:text-white">Kerja Bakti Mingguan:</strong> Bersama Ketua RT dan tetangga sekitar menjaga kebersihan selokan dan jalan gang secara guyub rukun.
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>

                </div>

                <!-- Banner Pengaduan Cepat Warga -->
                <div class="mt-10 p-6 sm:p-8 rounded-2xl bg-slate-50 dark:bg-zinc-900 border border-slate-200 dark:border-zinc-800 shadow-sm flex flex-col md:flex-row items-center justify-between gap-6">
                    <div class="space-y-1 text-center md:text-left">
                        <h3 class="text-lg font-black text-slate-900 dark:text-white">
                            Ada Tumpukan Sampah Liar atau Jadwal Terlewat di Wilayah Anda?
                        </h3>
                        <p class="text-xs text-slate-600 dark:text-zinc-400">
                            Laporkan langsung dengan mengunggah foto bukti lokasi. Petugas kebersihan armada desa akan segera menerima instruksi penjemputan.
                        </p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-black text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 text-xs font-bold shadow-xs transition-all">
                            Daftar Sebagai Warga
                        </a>
                        <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl border border-slate-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-slate-800 dark:text-white hover:bg-slate-100 dark:hover:bg-zinc-700 text-xs font-bold transition-all">
                            Masuk ke Akun
                        </a>
                    </div>
                </div>

            </div>
        </section>

    </main>

    <!-- 3. FOOTER RESMI PERSIS SESUAI INSTRUKSI -->
    <footer class="py-8 border-t border-white/10 bg-slate-950 text-center text-xs text-slate-400 transition-colors duration-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <p>&copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.</p>
        </div>
    </footer>

    <!-- SCRIPT FILTER PENCARIAN CERDAS & TOGGLE MODE GELAP / TERANG & SMOOTH SCROLL PRESISI -->
    <script>
        // 1. Logika Pengubah Tema Gelap / Terang (Dark / Light Mode)
        function applyTheme(isDark) {
            const html = document.documentElement;
            if (isDark) {
                html.classList.add('dark');
                localStorage.setItem('sidash_theme', 'dark');
            } else {
                html.classList.remove('dark');
                localStorage.setItem('sidash_theme', 'light');
            }
            updateThemeUI(isDark);
        }

        function toggleTheme() {
            const isCurrentlyDark = document.documentElement.classList.contains('dark');
            applyTheme(!isCurrentlyDark);
        }

        function updateThemeUI(isDark) {
            const icon = document.getElementById('themeIcon');
            const text = document.getElementById('themeText');
            const btn = document.getElementById('themeToggle');
            
            if (icon) {
                icon.className = isDark 
                    ? 'fa-solid fa-sun text-amber-400 text-xs' 
                    : 'fa-solid fa-moon text-slate-700 text-xs';
            }
            if (text) {
                text.textContent = isDark ? 'Mode Terang' : 'Mode Gelap';
            }
            if (btn) {
                btn.setAttribute('aria-label', isDark ? 'Beralih ke Mode Terang' : 'Beralih ke Mode Gelap');
            }
        }

        @php
            $schedulesJsonData = $schedules->map(function($s) {
                $rwNum = (int)$s->rw;
                $rwPadded = str_pad($rwNum, 2, '0', STR_PAD_LEFT);
                return [
                    'rw' => $rwNum,
                    'days' => strtolower($s->days),
                    'search' => strtolower(implode(' ', array_filter([
                        $rwPadded,
                        (string)$rwNum,
                        'rw ' . $rwNum,
                        'rw ' . $rwPadded,
                        'rw' . $rwNum,
                        'rw' . $rwPadded,
                        $s->area_name,
                        $s->days,
                        $s->time_slot,
                        $s->waste_type,
                        $s->officer_name,
                        $s->status,
                        $s->notes,
                    ]))),
                ];
            })->values();
        @endphp

        // Data Master 16 RW untuk Operasi Pencarian, Filter Hari & Pagination Ringkas
        const sidashSchedulesData = {!! json_encode($schedulesJsonData) !!};

        // Komponen Reaktif Alpine.js untuk Tabel Jadwal
        function scheduleTable() {
            return {
                search: '',
                dayFilter: 'all',
                perPage: 6,
                currentPage: 1,
                showAll: false,
                items: sidashSchedulesData || [],
                
                init() {
                    if (!this.items || this.items.length === 0) {
                        this.items = Array.from(document.querySelectorAll('.schedule-row')).map(row => ({
                            rw: parseInt(row.getAttribute('data-rw-int') || '0', 10),
                            days: (row.getAttribute('data-days') || '').toLowerCase(),
                            search: (row.getAttribute('data-search') || '').toLowerCase(),
                        }));
                    }
                    this.$watch('search', () => { this.currentPage = 1; });
                    this.$watch('dayFilter', () => { this.currentPage = 1; });
                },

                matchesDay(daysStr) {
                    if (this.dayFilter === 'all') {
                        return true;
                    }
                    return (daysStr || '').toLowerCase().includes(this.dayFilter.toLowerCase());
                },

                matchesSearch(rwNum, searchKeywords) {
                    if (!this.search || !this.search.trim()) {
                        return true;
                    }

                    const query = this.search.toLowerCase().trim();
                    const num = parseInt(rwNum, 10);

                    const rwRegex = /^(?:rw[\s\.\-_]*)?0*(\d{1,2})$/i;
                    const match = query.match(rwRegex);

                    if (match) {
                        const targetRw = parseInt(match[1], 10);
                        if (targetRw >= 1 && targetRw <= 16) {
                            return num === targetRw;
                        }
                    }

                    const text = (searchKeywords || '').toLowerCase();
                    if (text.includes(query)) {
                        return true;
                    }

                    const tokens = query.split(/\s+/).filter(t => t.length > 0);
                    return tokens.every(token => {
                        const tokenRwMatch = token.match(/^(?:rw[\s\.\-_]*)?0*(\d{1,2})$/i);
                        if (tokenRwMatch && parseInt(tokenRwMatch[1], 10) === num) {
                            return true;
                        }
                        return text.includes(token);
                    });
                },

                matchesFilter(item) {
                    return this.matchesDay(item.days) && this.matchesSearch(item.rw, item.search);
                },

                matchesFilterByRw(rwNum) {
                    const item = this.items.find(i => i.rw === parseInt(rwNum, 10));
                    return item ? this.matchesFilter(item) : false;
                },

                filteredItems() {
                    return this.items.filter(item => this.matchesFilter(item));
                },

                totalPages() {
                    const count = this.filteredItems().length;
                    return Math.max(1, Math.ceil(count / this.perPage));
                },

                displayedCount() {
                    const filtered = this.filteredItems();
                    if (this.showAll) {
                        return filtered.length;
                    }
                    const start = (this.currentPage - 1) * this.perPage;
                    return Math.max(0, Math.min(this.perPage, filtered.length - start));
                },

                isRowVisible(rwNum) {
                    const filtered = this.filteredItems();
                    const idx = filtered.findIndex(item => item.rw === parseInt(rwNum, 10));
                    if (idx === -1) {
                        return false;
                    }
                    if (this.showAll) {
                        return true;
                    }
                    const start = (this.currentPage - 1) * this.perPage;
                    const end = start + this.perPage;
                    return idx >= start && idx < end;
                },

                prevPage() {
                    if (this.currentPage > 1) {
                        this.currentPage--;
                    }
                },

                nextPage() {
                    if (this.currentPage < this.totalPages()) {
                        this.currentPage++;
                    }
                },

                toggleShowAll() {
                    this.showAll = !this.showAll;
                    if (!this.showAll) {
                        this.currentPage = 1;
                    }
                },

                hasResults() {
                    return this.filteredItems().length > 0;
                }
            };
        }

        // Daftarkan komponen ke Alpine.js
        document.addEventListener('alpine:init', () => {
            Alpine.data('scheduleTable', scheduleTable);
        });

        // Fallback JavaScript Murni: Menjamin pencarian tetap bekerja jika CDN Alpine belum termuat / offline
        function runVanillaSearch(rawQuery) {
            if (window.Alpine) {
                return;
            }
            const query = (rawQuery || '').toLowerCase().trim();
            const rows = document.querySelectorAll('.schedule-row');
            const emptyRow = document.getElementById('searchEmptyRow');
            let visibleCount = 0;

            const rwRegex = /^(?:rw[\s\.\-_]*)?0*(\d{1,2})$/i;
            const rwMatch = query.match(rwRegex);
            const searchedRwNum = rwMatch ? parseInt(rwMatch[1], 10) : null;
            const tokens = query.split(/\s+/).filter(t => t.length > 0);

            rows.forEach(function(row) {
                if (!query) {
                    row.style.display = '';
                    visibleCount++;
                    return;
                }

                const rowRwInt = parseInt(row.getAttribute('data-rw-int') || '0', 10);
                const rowSearchText = (row.getAttribute('data-search') || '').toLowerCase();
                let isMatch = false;

                if (searchedRwNum !== null && searchedRwNum >= 1 && searchedRwNum <= 16) {
                    if (rowRwInt === searchedRwNum) {
                        isMatch = true;
                    }
                }

                if (!isMatch) {
                    if (rowSearchText.includes(query)) {
                        isMatch = true;
                    } else if (tokens.length > 0) {
                        isMatch = tokens.every(token => {
                            const tokenRwMatch = token.match(/^(?:rw[\s\.\-_]*)?0*(\d{1,2})$/i);
                            if (tokenRwMatch && parseInt(tokenRwMatch[1], 10) === rowRwInt) {
                                return true;
                            }
                            return rowSearchText.includes(token);
                        });
                    }
                }

                if (isMatch) {
                    row.style.display = '';
                    visibleCount++;
                } else {
                    row.style.display = 'none';
                }
            });

            if (emptyRow) {
                if (visibleCount === 0) {
                    emptyRow.style.display = '';
                    emptyRow.classList.remove('hidden');
                } else {
                    emptyRow.style.display = 'none';
                    emptyRow.classList.add('hidden');
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Inisialisasi ikon UI tema
            const isCurrentlyDark = document.documentElement.classList.contains('dark');
            updateThemeUI(isCurrentlyDark);

            // 2. Navigasi Menu Navbar Smooth Scroll Presisi (Memperhitungkan Navbar Fixed 80px)
            document.querySelectorAll('.nav-smooth-link').forEach(function(anchor) {
                anchor.addEventListener('click', function(e) {
                    const href = this.getAttribute('href');
                    if (href && href.startsWith('#') && href.length > 1) {
                        const targetElem = document.querySelector(href);
                        if (targetElem) {
                            e.preventDefault();
                            const navOffset = 80; // Tinggi fixed navbar
                            const elementPosition = targetElem.getBoundingClientRect().top;
                            const offsetPosition = elementPosition + window.pageYOffset - navOffset;

                            window.scrollTo({
                                top: offsetPosition,
                                behavior: 'smooth'
                            });
                        }
                    }
                });
            });

            // 3. Fallback Input Event Listener murni pada elemen scheduleSearch
            const searchInput = document.getElementById('scheduleSearch');
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    runVanillaSearch(e.target.value);
                });
            }
        });
    </script>

</body>
</html>
