@extends('layouts.app')

@section('title', 'Admin - Pengaduan #' . $complaint->ticket_number)
@section('page_title', 'Tinjauan Pengaduan Sampah')
@section('page_subtitle', 'Panel Admin Pengelola Desa: Verifikasi aduan, tugaskan petugas lapangan, dan pantau penyelesaian')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Action Nav -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <a href="{{ route('admin.dashboard') }}" 
           class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-800 text-zinc-700 dark:text-zinc-200 hover:text-black dark:hover:text-white text-xs font-bold transition-all shadow-xs w-fit">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Dashboard Pengaduan</span>
        </a>

        <div class="flex items-center gap-2">
            @if($complaint->status === 'pending')
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-800 dark:bg-amber-950/40 dark:text-amber-300 border border-amber-200 dark:border-amber-800">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    Menunggu Verifikasi (Pending)
                </span>
            @elseif($complaint->status === 'processing')
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-sky-50 text-sky-800 dark:bg-sky-950/40 dark:text-sky-300 border border-sky-200 dark:border-sky-800">
                    <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                    Sedang Diproses Petugas
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800">
                    <i class="fa-solid fa-circle-check text-emerald-600"></i>
                    Selesai Diangkut (Completed)
                </span>
            @endif
        </div>
    </div>

    <!-- Main Card -->
    <div class="bg-white dark:bg-zinc-900 rounded-2xl border border-zinc-200 dark:border-zinc-800 shadow-sm overflow-hidden">
        
        <!-- Header -->
        <div class="p-5 sm:p-6 border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50/70 dark:bg-zinc-950/40 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="text-[11px] font-bold text-zinc-400 uppercase tracking-wider block mb-1">Tiket Pengaduan Resmi Desa</span>
                <div class="flex items-center gap-3">
                    <h2 class="text-xl sm:text-2xl font-black text-black dark:text-white font-mono">
                        #{{ $complaint->ticket_number }}
                    </h2>
                    <span class="px-2.5 py-0.5 rounded-lg bg-black text-white dark:bg-white dark:text-black text-xs font-bold font-mono">
                        RW {{ $complaint->rw }} / RT {{ $complaint->rt }}
                    </span>
                </div>
            </div>

            <div class="text-left sm:text-right text-xs text-zinc-500 dark:text-zinc-400">
                <p>Tanggal Dilaporkan:</p>
                <p class="font-bold text-zinc-800 dark:text-zinc-200 mt-0.5">
                    {{ $complaint->created_at->format('d F Y, H:i') }} WIB
                </p>
            </div>
        </div>

        <div class="p-5 sm:p-6 space-y-6">
            
            <!-- Citizen & Location Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 space-y-2 text-xs">
                    <p class="font-bold text-zinc-400 uppercase text-[10px] tracking-wider">Identitas Warga Pelapor:</p>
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
                    <p class="font-bold text-zinc-400 uppercase text-[10px] tracking-wider">Titik Lokasi Sampah:</p>
                    <p class="font-bold text-zinc-900 dark:text-white flex items-center gap-1.5">
                        <i class="fa-solid fa-location-dot text-rose-500"></i>
                        <span>Wilayah RW {{ $complaint->rw }} / RT {{ $complaint->rt }}</span>
                    </p>
                    <p class="text-zinc-700 dark:text-zinc-300 leading-relaxed font-medium">
                        {{ $complaint->address_detail }}
                    </p>
                </div>
            </div>

            <!-- Complaint Description -->
            <div class="text-xs">
                <h4 class="font-bold text-zinc-500 dark:text-zinc-400 text-[11px] uppercase tracking-wider mb-1">
                    Keterangan Penumpukan Sampah:
                </h4>
                <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 text-zinc-800 dark:text-zinc-200 leading-relaxed font-medium">
                    {{ $complaint->description }}
                </div>
            </div>

            <!-- Assigned Officer Info -->
            <div class="text-xs">
                <h4 class="font-bold text-zinc-500 dark:text-zinc-400 text-[11px] uppercase tracking-wider mb-2">
                    Status Penugasan Petugas Lapangan:
                </h4>
                @if($complaint->officer)
                    <div class="p-4 rounded-xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-black text-white dark:bg-white dark:text-black font-black flex items-center justify-center text-sm shrink-0">
                                <i class="fa-solid fa-truck-pickup"></i>
                            </div>
                            <div>
                                <h4 class="font-black text-sm text-zinc-900 dark:text-white">{{ $complaint->officer->name }}</h4>
                                <p class="text-zinc-500 text-[11px]">
                                    <i class="fa-brands fa-whatsapp text-emerald-600 mr-1"></i> {{ $complaint->officer->phone }}
                                    <span class="mx-1">•</span>
                                    <i class="fa-regular fa-envelope text-zinc-400 mr-1"></i> {{ $complaint->officer->email }}
                                </p>
                            </div>
                        </div>

                        <div class="text-left sm:text-right text-[11px] text-zinc-500">
                            <p>Ditugaskan: <strong class="text-zinc-900 dark:text-white">{{ $complaint->assigned_at ? $complaint->assigned_at->format('d/m/Y H:i') : '-' }} WIB</strong></p>
                            @if($complaint->started_at)
                                <p class="text-sky-600 font-bold mt-0.5">Mulai Menuju Lokasi: {{ $complaint->started_at->format('H:i') }} WIB</p>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="p-4 rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-amber-800 dark:text-amber-300 flex items-center justify-between gap-3">
                        <span class="flex items-center gap-2">
                            <i class="fa-solid fa-triangle-exclamation text-amber-600"></i>
                            <span>Pengaduan ini belum ditugaskan ke Petugas Lapangan manapun.</span>
                        </span>
                    </div>
                @endif
            </div>

            <!-- Photos Comparison -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <span class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-2 flex items-center gap-1.5">
                        <i class="fa-solid fa-camera"></i> Foto Laporan Awal (Bukti Warga):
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
                        <i class="fa-solid fa-circle-check text-emerald-600"></i> Foto Bukti Penyelesaian (Petugas):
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
                            <span>Petugas belum mengunggah foto bukti penyelesaian sampah.</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Citizen Feedback & Rating Display (If given) -->
            @if($complaint->rating)
                <div class="p-5 rounded-2xl bg-amber-50/70 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800 text-xs">
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center gap-2">
                            <span class="w-7 h-7 rounded-full bg-amber-500 text-white flex items-center justify-center text-xs font-black">
                                <i class="fa-solid fa-star"></i>
                            </span>
                            <span class="font-black text-sm text-amber-950 dark:text-amber-200">
                                Ulasan & Penilaian Kepuasan dari Warga:
                            </span>
                        </div>
                        <div class="flex text-amber-400 text-base">
                            @for($i = 1; $i <= 5; $i++)
                                <i class="fa-{{ $i <= $complaint->rating ? 'solid' : 'regular' }} fa-star"></i>
                            @endfor
                        </div>
                    </div>
                    <div class="bg-white dark:bg-zinc-900 p-3 rounded-xl border border-amber-200/80 dark:border-amber-900/50">
                        <p class="font-bold text-zinc-900 dark:text-white text-xs mb-1">
                            Rating: {{ $complaint->rating }} / 5 Bintang
                        </p>
                        <p class="text-zinc-700 dark:text-zinc-300 italic leading-relaxed">
                            "{{ $complaint->feedback_notes }}"
                        </p>
                        <p class="text-[10px] text-zinc-400 mt-2">
                            Dikirim pada: {{ $complaint->feedback_submitted_at ? $complaint->feedback_submitted_at->format('d/m/Y H:i') . ' WIB' : '-' }}
                        </p>
                    </div>
                </div>
            @endif

            <!-- ACTION STEP 1: FORM PENUGASAN PETUGAS OLEH ADMIN -->
            @if($complaint->status !== 'completed')
                <div class="p-5 rounded-2xl bg-zinc-50 dark:bg-zinc-950 border border-zinc-200 dark:border-zinc-800">
                    <h4 class="font-black text-sm text-zinc-900 dark:text-white mb-2 flex items-center gap-2">
                        <i class="fa-solid fa-user-gear"></i>
                        <span>{{ $complaint->assigned_to ? 'Tugaskan Ulang / Ubah Petugas' : 'Tugaskan Petugas Lapangan (Memicu Notifikasi WA & Email)' }}</span>
                    </h4>
                    <p class="text-xs text-zinc-500 dark:text-zinc-400 mb-4">
                        Saat tombol "Proses Penugasan" diklik, sistem akan otomatis mengirimkan pesan WhatsApp dan Email ke nomor serta alamat email petugas yang dipilih.
                    </p>

                    <form action="{{ route('admin.complaints.assign', $complaint) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label for="officer_id" class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-1.5">
                                Pilih Petugas Lapangan <span class="text-rose-500">*</span>
                            </label>
                            <select id="officer_id" name="officer_id" required
                                    class="w-full px-4 py-2.5 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs text-zinc-900 dark:text-zinc-100 focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white">
                                <option value="">-- Pilih Petugas Lapangan Siaga --</option>
                                @foreach($officers as $officer)
                                    <option value="{{ $officer->id }}" {{ $complaint->assigned_to === $officer->id ? 'selected' : '' }}>
                                        {{ $officer->name }} ({{ $officer->schedule_days ?: 'Jadwal Fleksibel' }} | {{ $officer->assigned_rw ?: 'Semua RW' }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="admin_notes" class="block text-xs font-bold text-zinc-700 dark:text-zinc-300 mb-1.5">
                                Catatan / Instruksi Khusus untuk Petugas (Opsional)
                            </label>
                            <textarea id="admin_notes" name="admin_notes" rows="2"
                                      class="w-full px-4 py-2.5 bg-white dark:bg-zinc-900 border border-zinc-300 dark:border-zinc-700 rounded-xl text-xs text-zinc-900 dark:text-zinc-100 placeholder-zinc-400 focus:outline-none focus:ring-2 focus:ring-black dark:focus:ring-white"
                                      placeholder="Contoh: Gunakan armada Tossa 01, titik tumpukan ada di belakang pos ronda...">{{ $complaint->admin_notes }}</textarea>
                        </div>

                        <button type="submit" 
                                class="w-full py-3 px-4 rounded-xl bg-black hover:bg-zinc-800 text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 font-black text-xs shadow-md transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Proses & Kirimkan Notifikasi ke Petugas Lapangan</span>
                        </button>
                    </form>
                </div>
            @endif

        </div>

    </div>

</div>
@endsection
