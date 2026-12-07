@extends('layouts.app')

@section('title', 'Detail Tugas #' . $complaint->ticket_number)
@section('page_title', 'Detail Penugasan Lapangan')
@section('page_subtitle', 'Tinjau alamat, keluhan sampah warga, dokumentasi foto, dan laporkan penanganan')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Action Nav -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('petugas.dashboard') }}" 
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-200 hover:text-black dark:hover:text-white text-xs font-bold transition-all shadow-xs w-fit">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Daftar Tugas</span>
        </a>

        <div class="flex items-center gap-2">
            @if($complaint->status === 'processing')
                @if(!$complaint->started_at)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                        <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                        Tugas Baru (Belum Bergerak)
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-800 dark:bg-sky-950/40 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                        <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                        Sedang Menuju Lokasi (Processing)
                    </span>
                @endif
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400"></i>
                    Selesai Ditangani
                </span>
            @endif
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        
        <!-- Header -->
        <div class="p-5 sm:p-6 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/70 dark:bg-zinc-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider block mb-1">Tiket Tugas Kebersihan</span>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-black text-black dark:text-white font-mono">
                        #{{ $complaint->ticket_number }}
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-black text-white dark:bg-white dark:text-black text-xs font-bold font-mono">
                        RW {{ $complaint->rw }} / RT {{ $complaint->rt }}
                    </span>
                </div>
            </div>

            <div class="text-left sm:text-right text-xs text-zinc-500 dark:text-zinc-400 space-y-1">
                <p>Dilaporkan Warga: <span class="font-bold text-zinc-800 dark:text-zinc-200">{{ $complaint->created_at->format('d/m/Y H:i') }} WIB</span></p>
                <p>Ditugaskan Admin: <span class="font-bold text-zinc-800 dark:text-zinc-200">{{ $complaint->assigned_at ? $complaint->assigned_at->format('d/m/Y H:i') . ' WIB' : '-' }}</span></p>
            </div>
        </div>

        <div class="p-5 sm:p-6 space-y-6">
            
            <!-- Citizen & Address Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 space-y-2 text-xs">
                    <p class="font-bold text-zinc-400 uppercase text-[10px] tracking-wider">Identitas Pelapor (Warga):</p>
                    <p class="font-black text-sm text-zinc-900 dark:text-white">{{ $complaint->user->name ?? 'Warga' }}</p>
                    <p class="text-zinc-600 dark:text-zinc-400 flex items-center gap-1.5">
                        <i class="fa-brands fa-whatsapp text-emerald-600 dark:text-emerald-400"></i>
                        <span>{{ $complaint->user->phone ?: 'No telp tidak tercatat' }}</span>
                    </p>
                    <p class="text-zinc-600 dark:text-zinc-400 flex items-center gap-1.5">
                        <i class="fa-regular fa-envelope text-zinc-400"></i>
                        <span>{{ $complaint->user->email ?? '-' }}</span>
                    </p>
                </div>

                <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 space-y-2 text-xs">
                    <p class="font-bold text-zinc-400 uppercase text-[10px] tracking-wider">Lokasi Penjemputan Sampah:</p>
                    <p class="font-bold text-zinc-900 dark:text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-rose-500"></i>
                        <span>Wilayah RW {{ $complaint->rw }} / RT {{ $complaint->rt }}</span>
                    </p>
                    <p class="text-zinc-700 dark:text-zinc-300 leading-relaxed font-medium">
                        {{ $complaint->address_detail }}
                    </p>
                </div>
            </div>

            <!-- Complaint Details & Admin Notes -->
            <div class="space-y-3 text-xs">
                <div>
                    <h4 class="font-bold text-zinc-500 dark:text-zinc-400 text-[11px] uppercase tracking-wider mb-1">
                        Keterangan Sampah dari Warga:
                    </h4>
                    <div class="p-3.5 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-zinc-800 dark:text-zinc-200 italic leading-relaxed">
                        "{{ $complaint->description }}"
                    </div>
                </div>

                @if($complaint->admin_notes)
                    <div>
                        <h4 class="font-bold text-zinc-500 dark:text-zinc-400 text-[11px] uppercase tracking-wider mb-1">
                            Instruksi Tambahan dari Admin Pengelola Desa:
                        </h4>
                        <div class="p-3.5 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-amber-900 dark:text-amber-200 font-semibold leading-relaxed">
                            <i class="fa-solid fa-circle-exclamation mr-1 text-amber-600"></i>
                            {{ $complaint->admin_notes }}
                        </div>
                    </div>
                @endif
            </div>

            <!-- Photos Comparison -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <span class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-camera"></i> Foto Bukti Sampah Dilaporkan:
                    </span>
                    <a href="{{ $complaint->photo_evidence_url }}" target="_blank" class="block h-52 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 relative group shadow-xs">
                        <img src="{{ $complaint->photo_evidence_url }}" alt="Foto Bukti Sampah" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                        <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Foto
                        </div>
                    </a>
                </div>

                <div>
                    <span class="block text-xs font-bold text-zinc-900 dark:text-white mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i> Foto Bukti Selesai Dibersihkan:
                    </span>
                    @if($complaint->completion_photo)
                        <a href="{{ $complaint->completion_photo_url }}" target="_blank" class="block h-52 rounded-xl overflow-hidden border-2 border-black dark:border-white relative group shadow-xs">
                            <img src="{{ $complaint->completion_photo_url }}" alt="Foto Selesai" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Foto Selesai
                            </div>
                        </a>
                    @else
                        <div class="h-52 rounded-xl border border-dashed border-zinc-300 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 flex flex-col items-center justify-center text-zinc-400 p-4 text-center text-xs">
                            <i class="fa-solid fa-camera-rotate text-3xl mb-2 text-zinc-300 dark:text-zinc-700"></i>
                            <span>Unggah foto bukti bersih setelah Anda selesai mengangkut sampah di lokasi ini.</span>
                        </div>
                    @endif
                </div>
            </div>

            @if($complaint->completion_notes)
                <div class="p-4 rounded-xl bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/50 text-xs">
                    <p class="font-bold text-emerald-900 dark:text-emerald-200 mb-1">
                        <i class="fa-solid fa-circle-check mr-1 text-emerald-600"></i> Laporan Selesai oleh Anda:
                    </p>
                    <p class="text-zinc-800 dark:text-zinc-200 italic leading-relaxed">
                        "{{ $complaint->completion_notes }}"
                    </p>
                    <span class="block text-[11px] text-zinc-400 mt-2">
                        Waktu Tuntas: {{ $complaint->completed_at ? $complaint->completed_at->format('d/m/Y H:i') . ' WIB' : '' }}
                    </span>
                </div>
            @endif

            @if($complaint->rating)
                <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 text-xs">
                    <div class="flex items-center justify-between mb-1.5">
                        <span class="font-black text-amber-900 dark:text-amber-200">Ulasan & Penilaian Pelayanan Warga:</span>
                        <div class="text-amber-500">
                            @for($i = 1; $i <= $complaint->rating; $i++)
                                <i class="fa-solid fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    @if($complaint->feedback_notes)
                        <p class="text-zinc-800 dark:text-zinc-200 italic">"{{ $complaint->feedback_notes }}"</p>
                    @endif
                </div>
            @endif

            <!-- ACTION BUTTONS: STEP 2 & STEP 3 -->
            @if($complaint->status === 'processing')
                <div class="pt-4 border-t border-zinc-200 dark:border-zinc-800 space-y-3">
                    @if(!$complaint->started_at)
                        <!-- Step 2: Tombol Mulai Tangani (Menuju Lokasi) -->
                        <form action="{{ route('petugas.tasks.start', $complaint) }}" method="POST">
                            @csrf
                            <button type="submit" 
                                    class="w-full py-3 px-4 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-black text-xs shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-truck-fast"></i>
                                <span>Mulai Tangani Sekarang (Kirim Notifikasi ke Warga bahwa Petugas Menuju Lokasi)</span>
                            </button>
                        </form>
                    @endif

                    <!-- Step 3: Form Penyelesaian Langsung di Halaman Detail -->
                    <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800">
                        <h4 class="font-black text-sm text-zinc-900 dark:text-white mb-2 flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                            <span>Form Penyelesaian Tugas (Unggah Foto Bukti Bersih)</span>
                        </h4>
                        <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4">
                            Setelah sampah selesai diangkut, ambil foto lokasi yang sudah bersih dan isi catatan penyelesaian. Notifikasi otomatis (WhatsApp & Email) akan terkirim ke warga pelapor.
                        </p>

                        <form action="{{ route('petugas.tasks.complete', $complaint) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                            @csrf

                            <div>
                                <label for="completion_photo" class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-1.5">
                                    Unggah Foto Bukti Lokasi Bersih <span class="text-rose-500">*</span>
                                </label>
                                <input type="file" id="completion_photo" name="completion_photo" accept="image/*" required
                                       class="w-full text-xs text-zinc-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-black file:text-white hover:file:bg-zinc-800 cursor-pointer border border-zinc-300 dark:border-zinc-700 rounded-xl p-2 bg-white dark:bg-zinc-900">
                            </div>

                            <div>
                                <label for="completion_notes" class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-1.5">
                                    Catatan Penyelesaian Tugas <span class="text-rose-500">*</span>
                                </label>
                                <textarea id="completion_notes" name="completion_notes" rows="3" required
                                          class="w-full px-4 py-2.5 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white transition-all"
                                          placeholder="Contoh: Sampah telah diangkut bersih menggunakan Tossa 01, lokasi disapu rapi..."></textarea>
                            </div>

                            <button type="submit" 
                                    class="w-full py-3 px-4 rounded-xl bg-black hover:bg-zinc-800 text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 font-black text-xs shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                                <i class="fa-solid fa-check-double"></i>
                                <span>Selesaikan Tugas & Kirim Notifikasi ke Warga</span>
                            </button>
                        </form>
                    </div>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
