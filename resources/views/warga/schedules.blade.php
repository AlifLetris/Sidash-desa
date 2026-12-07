@extends('layouts.app')

@section('title', 'Jadwal Pengambilan Sampah 16 RW')
@section('page_title', 'Jadwal Pengambilan Sampah')
@section('page_subtitle', 'Informasi jadwal operasional dan armada pengangkutan sampah untuk 16 Rukun Warga (RW) Desa Pedurungan')

@section('content')
<div class="space-y-6">

    <!-- Hero Announcement Card (Minimalist Black & White) -->
    <div class="relative overflow-hidden rounded-2xl bg-black p-6 sm:p-8 text-white shadow-xl border border-zinc-800">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-zinc-900 text-zinc-300 border border-zinc-700 text-xs font-bold mb-3">
                <i class="fa-solid fa-bell text-[11px] text-white"></i> Pelayanan Kebersihan Desa Terjadwal
            </span>
            <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white mb-2">
                Jadwal Pengangkutan Sampah Wilayah RW 01 s.d RW 16
            </h2>
            <p class="text-xs sm:text-sm text-zinc-300 leading-relaxed mb-5">
                Petugas kebersihan desa mengangkut sampah sesuai jadwal yang telah ditentukan. Mohon siapkan tempat sampah di depan rumah 15 menit sebelum jam operasional dimulai.
            </p>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('warga.complaints.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white hover:bg-zinc-200 text-black font-black text-xs shadow-md transition-all">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    <span>Sampah Belum Diambil? Lapor Di Sini</span>
                </a>
                <a href="{{ route('warga.complaints.history') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-zinc-900 hover:bg-zinc-800 text-white font-bold text-xs border border-zinc-700 transition-all">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>Riwayat Laporan Saya</span>
                </a>
            </div>
        </div>

        <div class="absolute right-[-20px] bottom-[-20px] text-white/5 text-9xl pointer-events-none hidden sm:block">
            <i class="fa-solid fa-calendar-days"></i>
        </div>
    </div>

    <!-- Filter Control Bar -->
    <div class="bg-white p-4 rounded-xl border border-zinc-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('warga.schedules.index') }}" class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
            <div class="flex items-center gap-2">
                <label for="rw" class="text-xs font-bold text-zinc-700 whitespace-nowrap">Filter RW:</label>
                <select name="rw" id="rw" onchange="this.form.submit()" class="text-xs font-medium bg-zinc-50 border border-zinc-300 rounded-lg px-3 py-2 text-zinc-800 focus:ring-2 focus:ring-black focus:outline-none">
                    <option value="">-- Semua RW (16 RW) --</option>
                    @foreach($allRws as $rw)
                        <option value="{{ $rw }}" {{ $selectedRw == $rw ? 'selected' : '' }}>RW {{ $rw }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex items-center gap-2">
                <label for="day" class="text-xs font-bold text-zinc-700 whitespace-nowrap">Hari:</label>
                <select name="day" id="day" onchange="this.form.submit()" class="text-xs font-medium bg-zinc-50 border border-zinc-300 rounded-lg px-3 py-2 text-zinc-800 focus:ring-2 focus:ring-black focus:outline-none">
                    <option value="">-- Semua Hari --</option>
                    <option value="Senin" {{ $selectedDay == 'Senin' ? 'selected' : '' }}>Senin</option>
                    <option value="Selasa" {{ $selectedDay == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                    <option value="Rabu" {{ $selectedDay == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                    <option value="Kamis" {{ $selectedDay == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                    <option value="Jumat" {{ $selectedDay == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                    <option value="Sabtu" {{ $selectedDay == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                    <option value="Minggu" {{ $selectedDay == 'Minggu' ? 'selected' : '' }}>Minggu</option>
                </select>
            </div>

            @if($selectedRw || $selectedDay)
                <a href="{{ route('warga.schedules.index') }}" class="text-xs font-semibold text-zinc-600 hover:text-black px-2 py-1 underline">
                    Reset Filter
                </a>
            @endif
        </form>

        <div class="text-xs text-zinc-500 font-medium">
            Menampilkan <span class="font-bold text-black">{{ $schedules->count() }}</span> Jadwal Wilayah
        </div>
    </div>

    <!-- Schedules Grid Cards (16 RW) -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($schedules as $schedule)
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs hover:border-black transition-all duration-200 overflow-hidden flex flex-col">
                
                <!-- Card Header -->
                <div class="p-5 border-b border-zinc-100 bg-zinc-50/70 flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-black text-white flex flex-col items-center justify-center font-black shadow-sm shrink-0">
                            <span class="text-[9px] uppercase tracking-wider font-bold opacity-80">RW</span>
                            <span class="text-lg leading-tight">{{ $schedule->rw }}</span>
                        </div>
                        <div>
                            <h3 class="font-bold text-zinc-900 text-sm leading-tight">{{ $schedule->area_name ?: 'Wilayah RW ' . $schedule->rw }}</h3>
                            <span class="inline-block mt-1 text-[11px] font-bold text-zinc-700 bg-zinc-100 px-2 py-0.5 rounded border border-zinc-200">
                                <i class="fa-solid fa-circle-check text-[10px] mr-1"></i> {{ $schedule->status }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-5 space-y-3.5 flex-1 text-xs">
                    
                    <div>
                        <p class="text-[11px] font-semibold text-zinc-400">Hari Pengangkutan</p>
                        <p class="font-black text-black text-sm mt-0.5">{{ $schedule->days }}</p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold text-zinc-400">Jam Operasional</p>
                        <p class="font-bold text-zinc-800 mt-0.5">{{ $schedule->time_slot }}</p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold text-zinc-400">Kategori Sampah</p>
                        <p class="font-medium text-zinc-700 mt-0.5">{{ $schedule->waste_type }}</p>
                    </div>

                    <div>
                        <p class="text-[11px] font-semibold text-zinc-400">Petugas / Armada</p>
                        <p class="font-semibold text-zinc-800 mt-0.5">{{ $schedule->officer_name }}</p>
                    </div>

                    @if($schedule->notes)
                        <div class="mt-3 p-3 bg-zinc-100 rounded-xl border border-zinc-200 text-zinc-800 text-[11px] leading-relaxed">
                            <strong>Catatan:</strong> {{ $schedule->notes }}
                        </div>
                    @endif

                </div>

                <!-- Card Footer Action -->
                <div class="p-3 bg-zinc-50 border-t border-zinc-100 text-center">
                    <a href="{{ route('warga.complaints.create', ['rw' => $schedule->rw]) }}" class="inline-flex items-center justify-center gap-1.5 w-full py-2 px-3 rounded-lg bg-black hover:bg-zinc-800 text-white font-bold text-xs transition-colors">
                        <i class="fa-solid fa-bullhorn text-[11px]"></i>
                        <span>Lapor Sampah di RW Ini</span>
                    </a>
                </div>

            </div>
        @empty
            <div class="col-span-full py-12 text-center bg-white rounded-2xl border border-zinc-200 p-6">
                <i class="fa-regular fa-calendar-xmark text-4xl text-zinc-300 mb-3 block"></i>
                <h4 class="text-base font-bold text-zinc-700">Tidak ada jadwal yang cocok</h4>
                <p class="text-xs text-zinc-500 mt-1">Coba ubah kriteria filter RW atau Hari.</p>
                <a href="{{ route('warga.schedules.index') }}" class="inline-block mt-4 text-xs font-bold text-black bg-zinc-100 px-4 py-2 rounded-lg border border-zinc-300">
                    Lihat Semua Jadwal
                </a>
            </div>
        @endforelse
    </div>

</div>
@endsection
