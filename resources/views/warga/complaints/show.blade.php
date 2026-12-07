@extends('layouts.app')

@section('title', 'Detail Laporan #' . $complaint->ticket_number)
@section('page_title', 'Detail Pengaduan Sampah')
@section('page_subtitle', 'Tinjau perkembangan penanganan, informasi petugas lapangan, bukti foto, dan ulasan kepuasan')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Navigation Bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('warga.complaints.history') }}" 
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-200 hover:text-black dark:hover:text-white hover:bg-zinc-50 dark:hover:bg-zinc-800 text-xs font-bold transition-all shadow-xs w-fit">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Riwayat Pengaduan</span>
        </a>

        <div class="flex items-center gap-2">
            <span class="text-xs text-zinc-500 dark:text-zinc-400">Status Laporan:</span>
            @if($complaint->status === 'pending')
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800/50">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    Menunggu Verifikasi (Pending)
                </span>
            @elseif($complaint->status === 'processing')
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 dark:bg-sky-950/40 text-sky-800 dark:text-sky-300 border border-sky-200 dark:border-sky-800/50">
                    <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                    Sedang Diproses (Petugas Menuju Lokasi)
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800/50">
                    <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400"></i>
                    Selesai Diangkut (Completed)
                </span>
            @endif
        </div>
    </div>

    <!-- Main Card Container -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        
        <!-- Header Dokumen Laporan -->
        <div class="p-5 sm:p-6 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/70 dark:bg-zinc-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider block mb-1">Tiket Pengaduan Warga</span>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-black text-black dark:text-white font-mono">
                        #{{ $complaint->ticket_number }}
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-zinc-200 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200 text-xs font-bold font-mono">
                        RW {{ $complaint->rw }} / RT {{ $complaint->rt }}
                    </span>
                </div>
            </div>

            <div class="text-left sm:text-right text-xs text-zinc-500 dark:text-zinc-400">
                <p>Dilaporkan pada:</p>
                <p class="font-bold text-zinc-800 dark:text-zinc-200 mt-0.5">
                    <i class="fa-regular fa-calendar-check mr-1 text-zinc-400"></i> {{ $complaint->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>

        <!-- 3-Step Workflow Progress Tracker -->
        <div class="p-5 sm:p-6 border-b border-zinc-200 dark:border-zinc-800 bg-white dark:bg-zinc-900">
            <h4 class="text-xs font-black text-zinc-400 uppercase tracking-wider mb-4">
                Perkembangan Alur Penanganan Sampah:
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 relative">
                
                <!-- Step 1: Pending / Laporan Diterima -->
                <div class="p-4 rounded-xl border {{ in_array($complaint->status, ['pending', 'processing', 'completed']) ? 'bg-zinc-50 dark:bg-zinc-950 border-black dark:border-white/40 ring-1 ring-black/10' : 'bg-zinc-50/50 border-zinc-200' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-black text-white dark:bg-white dark:text-black flex items-center justify-center text-xs font-black shrink-0">
                            <i class="fa-solid fa-check"></i>
                        </div>
                        <div>
                            <span class="block text-xs font-black text-zinc-900 dark:text-white">1. Laporan Terkirim</span>
                            <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">
                                {{ $complaint->created_at->format('d/m/Y H:i') }} WIB
                            </span>
                        </div>
                    </div>
                    <p class="text-[11px] text-zinc-600 dark:text-zinc-400 mt-2.5">
                        Laporan masuk ke antrean admin dan siap ditugaskan ke petugas lapangan.
                    </p>
                </div>

                <!-- Step 2: Processing / Petugas Menuju Lokasi -->
                <div class="p-4 rounded-xl border {{ in_array($complaint->status, ['processing', 'completed']) ? 'bg-zinc-50 dark:bg-zinc-950 border-black dark:border-white/40 ring-1 ring-black/10' : 'bg-zinc-50/40 dark:bg-zinc-950/20 border-zinc-200 dark:border-zinc-800 text-zinc-400' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black shrink-0 {{ in_array($complaint->status, ['processing', 'completed']) ? 'bg-black text-white dark:bg-white dark:text-black' : 'bg-zinc-200 dark:bg-zinc-800 text-zinc-400' }}">
                            @if(in_array($complaint->status, ['processing', 'completed']))
                                <i class="fa-solid fa-truck-fast"></i>
                            @else
                                2
                            @endif
                        </div>
                        <div>
                            <span class="block text-xs font-black {{ in_array($complaint->status, ['processing', 'completed']) ? 'text-zinc-900 dark:text-white' : 'text-zinc-400' }}">
                                2. Petugas Menuju Lokasi
                            </span>
                            <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">
                                {{ $complaint->started_at ? $complaint->started_at->format('d/m/Y H:i') . ' WIB' : ($complaint->assigned_at ? $complaint->assigned_at->format('d/m/Y H:i') . ' WIB' : 'Menunggu Penugasan') }}
                            </span>
                        </div>
                    </div>
                    <p class="text-[11px] {{ in_array($complaint->status, ['processing', 'completed']) ? 'text-zinc-600 dark:text-zinc-400' : 'text-zinc-400' }} mt-2.5">
                        Petugas lapangan kebersihan desa bergerak ke alamat penumpukan sampah.
                    </p>
                </div>

                <!-- Step 3: Completed / Selesai Dibersihkan -->
                <div class="p-4 rounded-xl border {{ $complaint->status === 'completed' ? 'bg-zinc-50 dark:bg-zinc-950 border-black dark:border-white/40 ring-1 ring-black/10' : 'bg-zinc-50/40 dark:bg-zinc-950/20 border-zinc-200 dark:border-zinc-800 text-zinc-400' }}">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-black shrink-0 {{ $complaint->status === 'completed' ? 'bg-black text-white dark:bg-white dark:text-black' : 'bg-zinc-200 dark:bg-zinc-800 text-zinc-400' }}">
                            @if($complaint->status === 'completed')
                                <i class="fa-solid fa-check-double"></i>
                            @else
                                3
                            @endif
                        </div>
                        <div>
                            <span class="block text-xs font-black {{ $complaint->status === 'completed' ? 'text-zinc-900 dark:text-white' : 'text-zinc-400' }}">
                                3. Selesai Diangkut
                            </span>
                            <span class="block text-[11px] text-zinc-500 dark:text-zinc-400 mt-0.5">
                                {{ $complaint->completed_at ? $complaint->completed_at->format('d/m/Y H:i') . ' WIB' : 'Dalam Pengerjaan' }}
                            </span>
                        </div>
                    </div>
                    <p class="text-[11px] {{ $complaint->status === 'completed' ? 'text-zinc-600 dark:text-zinc-400' : 'text-zinc-400' }} mt-2.5">
                        Sampah telah diangkut bersih dan foto bukti selesai telah terverifikasi.
                    </p>
                </div>

            </div>
        </div>

        <!-- Detail Konten Laporan & Foto -->
        <div class="p-5 sm:p-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
            
            <!-- Kolom Kiri: Informasi Laporan & Petugas -->
            <div class="space-y-4">
                <div>
                    <h3 class="text-xs font-black text-zinc-400 uppercase tracking-wider mb-2">Informasi Lokasi & Alamat</h3>
                    <div class="bg-zinc-50 dark:bg-zinc-950 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 space-y-2 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-zinc-500 dark:text-zinc-400 w-24">Wilayah:</span>
                            <span class="font-extrabold text-zinc-900 dark:text-white">RW {{ $complaint->rw }} / RT {{ $complaint->rt }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <span class="font-bold text-zinc-500 dark:text-zinc-400 w-24 shrink-0">Alamat Lengkap:</span>
                            <span class="text-zinc-800 dark:text-zinc-200 leading-relaxed">{{ $complaint->address_detail }}</span>
                        </div>
                        <div class="flex items-start gap-2 pt-2 border-t border-zinc-200 dark:border-zinc-800">
                            <span class="font-bold text-zinc-500 dark:text-zinc-400 w-24 shrink-0">Keterangan:</span>
                            <span class="text-zinc-800 dark:text-zinc-200 leading-relaxed italic bg-white dark:bg-zinc-900 p-2.5 rounded-lg border border-zinc-200 dark:border-zinc-800 w-full">
                                "{{ $complaint->description }}"
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Informasi Petugas Lapangan -->
                <div>
                    <h3 class="text-xs font-black text-zinc-400 uppercase tracking-wider mb-2">Petugas Lapangan Penangan</h3>
                    @if($complaint->officer)
                        <div class="bg-zinc-50 dark:bg-zinc-950 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 flex items-center justify-between gap-3 text-xs">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-black text-white dark:bg-white dark:text-black font-black flex items-center justify-center text-sm shrink-0">
                                    <i class="fa-solid fa-truck-pickup"></i>
                                </div>
                                <div>
                                    <h4 class="font-black text-sm text-zinc-900 dark:text-white">{{ $complaint->officer->name }}</h4>
                                    <p class="text-zinc-500 dark:text-zinc-400 text-[11px] mt-0.5">
                                        <i class="fa-brands fa-whatsapp text-emerald-600 dark:text-emerald-400 mr-1"></i>
                                        {{ $complaint->officer->phone ?: 'Terhubung ke sistem otomatis' }}
                                    </p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-zinc-200 dark:bg-zinc-800 text-zinc-800 dark:text-zinc-200">
                                Petugas Siaga Desa
                            </span>
                        </div>
                    @else
                        <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-dashed border-zinc-300 dark:border-zinc-800 text-center text-xs text-zinc-500">
                            <i class="fa-solid fa-hourglass-start text-base mb-1 block text-zinc-400"></i>
                            Menunggu admin menugaskan petugas lapangan untuk rute wilayah ini.
                        </div>
                    @endif
                </div>

                @if($complaint->completion_notes)
                    <div>
                        <h3 class="text-xs font-black text-zinc-400 uppercase tracking-wider mb-2">Catatan Penuntasan oleh Petugas</h3>
                        <div class="p-3.5 bg-emerald-50 dark:bg-emerald-950/30 border border-emerald-200 dark:border-emerald-800/50 rounded-xl text-xs text-emerald-900 dark:text-emerald-200">
                            <i class="fa-solid fa-clipboard-check text-emerald-600 dark:text-emerald-400 mr-1"></i>
                            <span class="font-semibold italic">"{{ $complaint->completion_notes }}"</span>
                        </div>
                    </div>
                @endif
            </div>

            <!-- Kolom Kanan: Foto Bukti Sebelum & Sesudah -->
            <div class="space-y-4">
                <h3 class="text-xs font-black text-zinc-400 uppercase tracking-wider mb-2">Dokumentasi Foto Bukti</h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Foto Sampah Dilaporkan -->
                    <div>
                        <span class="block text-[11px] font-bold text-zinc-600 dark:text-zinc-400 mb-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-camera"></i> Foto Laporan Warga:
                        </span>
                        <a href="{{ $complaint->photo_evidence_url }}" target="_blank" class="block h-44 rounded-xl overflow-hidden border border-zinc-200 dark:border-zinc-800 relative group shadow-xs">
                            <img src="{{ $complaint->photo_evidence_url }}" alt="Foto Sampah Belum Diambil" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                <i class="fa-solid fa-magnifying-glass-plus mr-1.5"></i> Perbesar Foto
                            </div>
                        </a>
                    </div>

                    <!-- Foto Selesai Dibersihkan -->
                    <div>
                        <span class="block text-[11px] font-bold text-zinc-900 dark:text-white mb-1.5 flex items-center gap-1">
                            <i class="fa-solid fa-circle-check text-emerald-600 dark:text-emerald-400"></i> Bukti Selesai Dibersihkan:
                        </span>
                        @if($complaint->completion_photo)
                            <a href="{{ $complaint->completion_photo_url }}" target="_blank" class="block h-44 rounded-xl overflow-hidden border-2 border-black dark:border-white relative group shadow-xs">
                                <img src="{{ $complaint->completion_photo_url }}" alt="Foto Bukti Bersih Selesai" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-bold">
                                    <i class="fa-solid fa-magnifying-glass-plus mr-1.5"></i> Perbesar Bukti Bersih
                                </div>
                            </a>
                        @else
                            <div class="h-44 rounded-xl border border-dashed border-zinc-300 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-950 flex flex-col items-center justify-center text-zinc-400 p-4 text-center text-xs">
                                <i class="fa-solid fa-camera-rotate text-2xl mb-1.5 text-zinc-300 dark:text-zinc-700"></i>
                                <span>Foto bukti bersih akan diunggah oleh petugas setelah pengangkutan tuntas.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

        <!-- ========================================================================= -->
        <!-- FITUR SARAN, KRITIK & RATING BINTANG 1-5 (FEEDBACK WARGA ATAS PELAYANAN) -->
        <!-- Khusus untuk pengaduan yang statusnya sudah 'completed'                     -->
        <!-- ========================================================================= -->
        @if($complaint->status === 'completed')
            <div class="border-t-2 border-zinc-200 dark:border-zinc-800 bg-zinc-50/70 dark:bg-zinc-950/60 p-5 sm:p-8">
                
                <div class="max-w-2xl mx-auto">
                    
                    @if($complaint->rating)
                        <!-- Jika Warga Sudah Memberikan Ulasan -->
                        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 shadow-xs">
                            <div class="flex items-center justify-between gap-3 border-b border-zinc-100 dark:border-zinc-800 pb-3 mb-4">
                                <div class="flex items-center gap-2">
                                    <span class="w-8 h-8 rounded-full bg-emerald-100 dark:bg-emerald-950/50 text-emerald-800 dark:text-emerald-300 flex items-center justify-center text-sm font-black">
                                        <i class="fa-solid fa-star"></i>
                                    </span>
                                    <div>
                                        <h4 class="text-sm font-black text-zinc-900 dark:text-white">Ulasan & Penilaian Pelayanan Anda</h4>
                                        <p class="text-[11px] text-zinc-500">Tersimpan dan diteruskan ke Admin Desa</p>
                                    </div>
                                </div>
                                <span class="text-[11px] text-zinc-400">
                                    {{ $complaint->feedback_submitted_at ? $complaint->feedback_submitted_at->format('d M Y, H:i') . ' WIB' : '' }}
                                </span>
                            </div>

                            <!-- Star Display -->
                            <div class="flex items-center gap-3 mb-3">
                                <div class="flex text-amber-400 text-lg">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa-{{ $i <= $complaint->rating ? 'solid' : 'regular' }} fa-star"></i>
                                    @endfor
                                </div>
                                <span class="font-extrabold text-sm text-zinc-900 dark:text-white">
                                    {{ $complaint->rating }} / 5 Bintang
                                </span>
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-zinc-100 dark:bg-zinc-800 text-zinc-700 dark:text-zinc-300">
                                    @if($complaint->rating == 5) Sangat Puas
                                    @elseif($complaint->rating == 4) Puas
                                    @elseif($complaint->rating == 3) Cukup
                                    @elseif($complaint->rating == 2) Kurang Puas
                                    @else Sangat Kecewa
                                    @endif
                                </span>
                            </div>

                            <!-- Feedback Notes Display -->
                            <div class="bg-zinc-50 dark:bg-zinc-950 p-4 rounded-xl border border-zinc-200 dark:border-zinc-800 text-xs">
                                <p class="text-[11px] font-bold text-zinc-500 dark:text-zinc-400 mb-1">Masukan / Saran & Kritik:</p>
                                <p class="text-zinc-800 dark:text-zinc-200 italic leading-relaxed">
                                    "{{ $complaint->feedback_notes }}"
                                </p>
                            </div>

                            <p class="text-[11px] text-emerald-700 dark:text-emerald-400 mt-3 text-center font-semibold">
                                <i class="fa-solid fa-circle-check mr-1"></i> Terima kasih atas partisipasi Anda dalam membantu kami meningkatkan mutu kebersihan desa!
                            </p>
                        </div>

                    @else
                        <!-- Form Interaktif Pengisian Rating & Ulasan Pelayanan -->
                        <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 p-6 shadow-sm"
                             x-data="{
                                rating: 5,
                                hoverRating: 5,
                                ratingLabels: {
                                    1: '1 Bintang - Sangat Kecewa / Belum Bersih',
                                    2: '2 Bintang - Kurang Puas',
                                    3: '3 Bintang - Cukup',
                                    4: '4 Bintang - Puas / Penanganan Cepat',
                                    5: '5 Bintang - Sangat Puas / Pelayanan Luar Biasa'
                                }
                             }">
                            
                            <div class="text-center mb-6">
                                <span class="w-10 h-10 rounded-full bg-black text-white dark:bg-white dark:text-black font-black flex items-center justify-center mx-auto text-base mb-2">
                                    <i class="fa-solid fa-star"></i>
                                </span>
                                <h3 class="text-base font-black text-zinc-900 dark:text-white">
                                    Bagaimana Kinerja Petugas Pengangkut Sampah?
                                </h3>
                                <p class="text-xs text-zinc-500 dark:text-zinc-400 mt-1">
                                    Laporan Anda telah selesai ditangani. Berikan rating bintang dan saran/kritik untuk evaluasi pelayanan kebersihan Desa Pedurungan.
                                </p>
                            </div>

                            <form action="{{ route('warga.complaints.feedback', $complaint) }}" method="POST" class="space-y-5">
                                @csrf

                                <!-- Interactive Star Rating Input -->
                                <div class="text-center">
                                    <label class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-2">
                                        Pilih Penilaian Bintang (1 s.d 5):
                                    </label>
                                    
                                    <input type="hidden" name="rating" :value="rating" required>

                                    <div class="inline-flex items-center gap-1.5 p-2 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800">
                                        <template x-for="star in [1, 2, 3, 4, 5]" :key="star">
                                            <button type="button" 
                                                    @click="rating = star"
                                                    @mouseenter="hoverRating = star"
                                                    @mouseleave="hoverRating = rating"
                                                    class="p-2 transition-transform transform hover:scale-125 focus:outline-none cursor-pointer"
                                                    :title="'Beri ' + star + ' Bintang'">
                                                <i class="fa-star text-2xl transition-colors duration-150"
                                                   :class="(hoverRating >= star) ? 'fa-solid text-amber-400 drop-shadow-xs' : 'fa-regular text-zinc-300 dark:text-zinc-700'"></i>
                                            </button>
                                        </template>
                                    </div>

                                    <p class="text-xs font-bold text-zinc-800 dark:text-zinc-200 mt-2 h-4" x-text="ratingLabels[hoverRating || rating]"></p>
                                </div>

                                <!-- Textarea Saran & Kritik -->
                                <div>
                                    <label for="feedback_notes" class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-1.5">
                                        Masukan / Saran & Kritik Pelayanan <span class="text-rose-500">*</span>
                                    </label>
                                    <textarea id="feedback_notes" name="feedback_notes" rows="3" required
                                              class="w-full px-4 py-3 bg-zinc-50 dark:bg-zinc-950 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white transition-all"
                                              placeholder="Contoh: Petugas sangat sigap dan ramah, lokasi disapu bersih setelah pengangkutan..."></textarea>
                                </div>

                                <button type="submit" 
                                        class="w-full py-3 px-4 rounded-xl bg-black hover:bg-zinc-800 text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 font-extrabold text-xs shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Kirimkan Ulasan & Penilaian ke Admin Desa</span>
                                </button>
                            </form>
                        </div>
                    @endif

                </div>

            </div>
        @endif

    </div>

</div>
@endsection
