@extends('layouts.app')

@section('title', 'Riwayat Pengaduan Sampah Saya')
@section('page_title', 'Riwayat Pengaduan')
@section('page_subtitle', 'Pantau perkembangan status pengaduan sampah Anda dari pending, diproses, hingga selesai')

@section('content')
<div class="space-y-6">

    <!-- Stat Counter Summary Cards (Minimalist Black & White) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        
        <a href="{{ route('warga.complaints.history') }}" class="p-4 rounded-2xl bg-white border {{ empty($status) ? 'border-black ring-2 ring-black/10' : 'border-zinc-200' }} shadow-xs transition-all hover:shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-500">Semua Laporan</span>
                <span class="w-8 h-8 rounded-lg bg-zinc-100 text-black flex items-center justify-center text-xs font-bold">
                    <i class="fa-solid fa-folder-open"></i>
                </span>
            </div>
            <p class="text-2xl font-black text-black mt-2">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Total pengaduan diajukan</p>
        </a>

        <a href="{{ route('warga.complaints.history', ['status' => 'pending']) }}" class="p-4 rounded-2xl bg-white border {{ $status === 'pending' ? 'border-black ring-2 ring-black/10' : 'border-zinc-200' }} shadow-xs transition-all hover:shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-700">Menunggu (Pending)</span>
                <span class="w-8 h-8 rounded-lg bg-zinc-100 text-zinc-800 flex items-center justify-center text-xs font-bold">
                    <i class="fa-solid fa-hourglass-start"></i>
                </span>
            </div>
            <p class="text-2xl font-black text-black mt-2">{{ $stats['pending'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Verifikasi admin desa</p>
        </a>

        <a href="{{ route('warga.complaints.history', ['status' => 'processing']) }}" class="p-4 rounded-2xl bg-white border {{ $status === 'processing' ? 'border-black ring-2 ring-black/10' : 'border-zinc-200' }} shadow-xs transition-all hover:shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-700">Sedang Diproses</span>
                <span class="w-8 h-8 rounded-lg bg-zinc-100 text-zinc-800 flex items-center justify-center text-xs font-bold">
                    <i class="fa-solid fa-truck-fast"></i>
                </span>
            </div>
            <p class="text-2xl font-black text-black mt-2">{{ $stats['processing'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Petugas menuju lokasi</p>
        </a>

        <a href="{{ route('warga.complaints.history', ['status' => 'completed']) }}" class="p-4 rounded-2xl bg-white border {{ $status === 'completed' ? 'border-black ring-2 ring-black/10' : 'border-zinc-200' }} shadow-xs transition-all hover:shadow-sm">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-700">Selesai (Completed)</span>
                <span class="w-8 h-8 rounded-lg bg-zinc-100 text-black flex items-center justify-center text-xs font-bold">
                    <i class="fa-solid fa-check-double"></i>
                </span>
            </div>
            <p class="text-2xl font-black text-black mt-2">{{ $stats['completed'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Sampah telah diangkut</p>
        </a>

    </div>

    <!-- Header Action Bar -->
    <div class="flex items-center justify-between gap-4">
        <div>
            <h3 class="text-sm font-bold text-zinc-800">Daftar Status Pengaduan Anda</h3>
            <p class="text-xs text-zinc-500">Klik laporan untuk melihat detail lengkap beserta foto bukti sebelum dan sesudah</p>
        </div>
        <a href="{{ route('warga.complaints.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-sm transition-all shrink-0">
            <i class="fa-solid fa-plus"></i>
            <span>Buat Laporan Baru</span>
        </a>
    </div>

    <!-- Complaint History List -->
    <div class="space-y-4">
        @forelse($complaints as $complaint)
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs hover:border-black transition-all p-5 sm:p-6">
                
                <!-- Top Row: Ticket & Status Badge -->
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-100 pb-4">
                    <div class="flex items-center gap-3">
                        <span class="font-mono font-bold text-xs sm:text-sm text-black bg-zinc-100 px-3 py-1 rounded-lg border border-zinc-300">
                            #{{ $complaint->ticket_number }}
                        </span>
                        <span class="text-xs text-zinc-400">
                            <i class="fa-regular fa-clock mr-1"></i> {{ $complaint->created_at->format('d M Y, H:i') }} WIB
                        </span>
                    </div>

                    <div>
                        @if($complaint->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-zinc-100 text-zinc-800 border border-zinc-300">
                                <span class="w-2 h-2 rounded-full bg-zinc-600 animate-pulse"></span>
                                Menunggu Verifikasi (Pending)
                            </span>
                        @elseif($complaint->status === 'processing')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-zinc-900 text-white border border-zinc-700">
                                <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                                Sedang Diproses Petugas (Processing)
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-black text-white border border-black">
                                <i class="fa-solid fa-circle-check text-white"></i>
                                Selesai Diangkut (Completed)
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Step Progress Tracker (Minimalist Black & White) -->
                <div class="py-5 border-b border-zinc-100">
                    <p class="text-[11px] font-black text-zinc-400 uppercase tracking-wider mb-3">Status Alur Penanganan:</p>
                    <div class="grid grid-cols-3 gap-2 relative">
                        
                        <!-- Step 1: Pending -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ in_array($complaint->status, ['pending', 'processing', 'completed']) ? 'bg-black text-white' : 'bg-zinc-200 text-zinc-500' }}">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <span class="text-[11px] font-bold text-zinc-900 mt-1.5">1. Laporan Dikirim</span>
                            <span class="text-[10px] text-zinc-400">{{ $complaint->created_at->format('d/m H:i') }}</span>
                        </div>

                        <!-- Step 2: Processing -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ in_array($complaint->status, ['processing', 'completed']) ? 'bg-black text-white' : 'bg-zinc-200 text-zinc-400' }}">
                                @if(in_array($complaint->status, ['processing', 'completed']))
                                    <i class="fa-solid fa-truck-fast"></i>
                                @else
                                    2
                                @endif
                            </div>
                            <span class="text-[11px] font-bold {{ in_array($complaint->status, ['processing', 'completed']) ? 'text-black' : 'text-zinc-400' }} mt-1.5">2. Penugasan Petugas</span>
                            <span class="text-[10px] text-zinc-400">
                                {{ $complaint->assigned_at ? $complaint->assigned_at->format('d/m H:i') : 'Menunggu' }}
                            </span>
                        </div>

                        <!-- Step 3: Completed -->
                        <div class="flex flex-col items-center text-center">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold {{ $complaint->status === 'completed' ? 'bg-black text-white' : 'bg-zinc-200 text-zinc-400' }}">
                                @if($complaint->status === 'completed')
                                    <i class="fa-solid fa-check-double"></i>
                                @else
                                    3
                                @endif
                            </div>
                            <span class="text-[11px] font-bold {{ $complaint->status === 'completed' ? 'text-black' : 'text-zinc-400' }} mt-1.5">3. Selesai Dibersihkan</span>
                            <span class="text-[10px] text-zinc-400">
                                {{ $complaint->completed_at ? $complaint->completed_at->format('d/m H:i') : 'Dalam Proses' }}
                            </span>
                        </div>

                    </div>
                </div>

                <!-- Main Content Body -->
                <div class="py-4 grid grid-cols-1 md:grid-cols-3 gap-6">
                    
                    <!-- Left: Details & Officer Info -->
                    <div class="md:col-span-2 space-y-3 text-xs">
                        <div class="flex items-center gap-2">
                            <span class="px-2.5 py-1 rounded-md bg-black text-white font-bold">
                                RW {{ $complaint->rw }} / RT {{ $complaint->rt }}
                            </span>
                            <span class="text-zinc-700 truncate">
                                <i class="fa-solid fa-location-dot text-black mr-1"></i> {{ $complaint->address_detail }}
                            </span>
                        </div>

                        <div>
                            <p class="text-[11px] font-semibold text-zinc-400">Keterangan Laporan:</p>
                            <p class="text-zinc-900 mt-0.5 leading-relaxed bg-zinc-50 p-3 rounded-xl border border-zinc-200 font-medium">
                                {{ $complaint->description }}
                            </p>
                        </div>

                        @if($complaint->officer)
                            <div class="p-3 bg-zinc-50 rounded-xl border border-zinc-200 flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center font-bold shrink-0">
                                    <i class="fa-solid fa-truck-pickup text-sm"></i>
                                </div>
                                <div>
                                    <p class="text-[10px] font-bold text-zinc-500 uppercase tracking-wider">Petugas Ditugaskan:</p>
                                    <p class="font-bold text-black text-xs">{{ $complaint->officer->name }}</p>
                                    <p class="text-[11px] text-zinc-500">
                                        <i class="fa-brands fa-whatsapp text-black mr-1"></i> {{ $complaint->officer->phone ?: 'Nomor terhubung via sistem' }}
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($complaint->completion_notes)
                            <div class="p-3 bg-zinc-100 rounded-xl border border-zinc-300 text-zinc-900">
                                <p class="text-[11px] font-bold text-black flex items-center gap-1.5 mb-1">
                                    <i class="fa-solid fa-circle-check"></i> Catatan Penyelesaian oleh Petugas:
                                </p>
                                <p class="text-xs leading-relaxed italic">"{{ $complaint->completion_notes }}"</p>
                            </div>
                        @endif
                    </div>

                    <!-- Right: Photos (Before & After) -->
                    <div class="space-y-3">
                        <div>
                            <p class="text-[11px] font-bold text-zinc-600 mb-1.5 flex items-center gap-1">
                                <i class="fa-solid fa-camera text-black"></i> Foto Sampah Dilaporkan:
                            </p>
                            <a href="{{ $complaint->photo_evidence_url }}" target="_blank" class="block relative group overflow-hidden rounded-xl border border-zinc-300">
                                <img src="{{ $complaint->photo_evidence_url }}" alt="Foto Bukti Sampah" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-semibold">
                                    <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Foto
                                </div>
                            </a>
                        </div>

                        @if($complaint->completion_photo)
                            <div>
                                <p class="text-[11px] font-bold text-black mb-1.5 flex items-center gap-1">
                                    <i class="fa-solid fa-circle-check text-black"></i> Foto Bukti Selesai Dibersihkan:
                                </p>
                                <a href="{{ $complaint->completion_photo_url }}" target="_blank" class="block relative group overflow-hidden rounded-xl border-2 border-black">
                                    <img src="{{ $complaint->completion_photo_url }}" alt="Foto Bukti Selesai" class="w-full h-32 object-cover group-hover:scale-105 transition-transform duration-300">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center text-white text-xs font-semibold">
                                        <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Bukti Selesai
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>

                </div>

                <!-- Bottom Action & Rating Summary -->
                <div class="mt-4 pt-4 border-t border-zinc-100 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-2">
                        @if($complaint->status === 'completed')
                            @if($complaint->rating)
                                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-amber-50 dark:bg-amber-950/40 text-amber-800 dark:text-amber-300 border border-amber-200 dark:border-amber-800 text-xs font-bold">
                                    <span class="text-amber-500">
                                        @for($i = 1; $i <= $complaint->rating; $i++)
                                            <i class="fa-solid fa-star"></i>
                                        @endfor
                                    </span>
                                    <span>Ulasan Anda: {{ $complaint->rating }}/5 Bintang</span>
                                </div>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl bg-emerald-50 dark:bg-emerald-950/40 text-emerald-800 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800 text-xs font-bold animate-pulse">
                                    <i class="fa-regular fa-star"></i>
                                    <span>Belum Diulas - Beri Rating Pelayanan</span>
                                </span>
                            @endif
                        @endif
                    </div>

                    <a href="{{ route('warga.complaints.show', $complaint) }}" 
                       class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-xl bg-black hover:bg-zinc-800 text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 text-xs font-bold transition-all shadow-xs w-full sm:w-auto">
                        <span>Lihat Detail @if($complaint->status === 'completed' && !$complaint->rating) & Beri Rating @endif</span>
                        <i class="fa-solid fa-arrow-right text-[11px]"></i>
                    </a>
                </div>

            </div>
        @empty
            <div class="py-16 text-center bg-white rounded-2xl border border-zinc-200 p-6">
                <div class="w-16 h-16 rounded-full bg-zinc-100 text-black flex items-center justify-center mx-auto text-2xl mb-3">
                    <i class="fa-solid fa-clipboard-check"></i>
                </div>
                <h4 class="text-base font-bold text-zinc-800">Belum ada pengaduan</h4>
                <p class="text-xs text-zinc-500 mt-1 max-w-sm mx-auto">
                    Jika terdapat sampah di jadwal hari ini yang belum terangkut di RW Anda, silakan buat laporan pengaduan.
                </p>
                <a href="{{ route('warga.complaints.create') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-md transition-all">
                    <i class="fa-solid fa-plus"></i>
                    <span>Buat Pengaduan Sekarang</span>
                </a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $complaints->links() }}
    </div>

</div>
@endsection
