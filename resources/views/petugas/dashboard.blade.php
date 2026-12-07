@extends('layouts.app')

@section('title', 'Dashboard Petugas Lapangan')
@section('page_title', 'Tugas Penjemputan Sampah')
@section('page_subtitle', 'Panel Petugas Lapangan: Tinjau lokasi penugasan, bersihkan sampah, dan unggah foto bukti selesai')

@section('content')
<div class="space-y-6">

    <!-- Officer Profile Banner -->
    <div class="relative overflow-hidden rounded-2xl bg-black p-6 text-white shadow-sm border border-zinc-800">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-white text-black font-black flex items-center justify-center text-2xl shadow-md shrink-0">
                    <i class="fa-solid fa-truck-pickup"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <h2 class="text-lg font-bold text-white">{{ $officer->name }}</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-zinc-800 text-zinc-200 border border-zinc-700">
                            Petugas Aktif
                        </span>
                    </div>
                    <p class="text-xs text-zinc-400 mt-1 flex flex-wrap items-center gap-x-2 gap-y-1">
                        <span>
                            <i class="fa-solid fa-calendar-days mr-1 text-emerald-400"></i> Jadwal Hari: <strong class="text-white">{{ $officer->schedule_days ?: 'Sesuai Penugasan' }}</strong>
                        </span>
                        <span>•</span>
                        <span>
                            <i class="fa-solid fa-map-location-dot mr-1 text-zinc-300"></i> Wilayah Tugas: <strong class="text-white">{{ $officer->assigned_rw ?: 'Semua Wilayah RW' }}</strong>
                        </span>
                        <span>•</span>
                        <span>
                            <i class="fa-brands fa-whatsapp text-zinc-300 mr-0.5"></i> {{ $officer->phone ?: 'No telp belum diatur' }}
                        </span>
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <div class="px-4 py-2 rounded-xl bg-zinc-900 border border-zinc-800 text-center min-w-[100px]">
                    <span class="block text-2xl font-black text-white">{{ $stats['active_tasks'] }}</span>
                    <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-bold">Tugas Aktif</span>
                </div>
                <div class="px-4 py-2 rounded-xl bg-zinc-900 border border-zinc-800 text-center min-w-[100px]">
                    <span class="block text-2xl font-black text-white">{{ $stats['completed_tasks'] }}</span>
                    <span class="text-[10px] uppercase tracking-wider text-zinc-400 font-bold">Tugas Selesai</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Navigation Tabs (Tugas Aktif vs Riwayat Selesai) -->
    <div class="flex items-center gap-2 border-b border-zinc-200 pb-3">
        <a href="{{ route('petugas.dashboard', ['tab' => 'active']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $tab !== 'completed' ? 'bg-black text-white shadow-xs' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200' }}">
            <i class="fa-solid fa-hourglass-half"></i>
            <span>Tugas Perlu Dikerjakan (Processing)</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $tab !== 'completed' ? 'bg-zinc-800 text-white' : 'bg-zinc-200 text-zinc-700' }}">
                {{ $stats['active_tasks'] }}
            </span>
        </a>

        <a href="{{ route('petugas.dashboard', ['tab' => 'completed']) }}" 
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl text-xs font-bold transition-all {{ $tab === 'completed' ? 'bg-black text-white shadow-xs' : 'bg-white text-zinc-600 hover:bg-zinc-100 border border-zinc-200' }}">
            <i class="fa-solid fa-circle-check"></i>
            <span>Riwayat Tugas Selesai</span>
            <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $tab === 'completed' ? 'bg-zinc-800 text-white' : 'bg-zinc-200 text-zinc-700' }}">
                {{ $stats['completed_tasks'] }}
            </span>
        </a>
    </div>

    <!-- Tasks Grid List -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($tasks as $task)
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs hover:border-black transition-all flex flex-col overflow-hidden">
                
                <!-- Card Header -->
                <div class="p-4 border-b border-zinc-200 bg-zinc-50 flex items-center justify-between">
                    <div>
                        <span class="font-mono font-bold text-xs text-black bg-zinc-200/80 px-2 py-0.5 rounded border border-zinc-300">
                            #{{ $task->ticket_number }}
                        </span>
                        <div class="text-[10px] text-zinc-500 mt-1">
                            Ditugaskan: {{ $task->assigned_at ? $task->assigned_at->format('d/m/Y H:i') : $task->created_at->format('d/m/Y H:i') }} WIB
                        </div>
                    </div>

                    @if($task->status === 'processing')
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-zinc-100 text-zinc-900 border border-zinc-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-black animate-pulse"></span>
                            Processing
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-black text-white border border-black">
                            <i class="fa-solid fa-circle-check text-white"></i> Completed
                        </span>
                    @endif
                </div>

                <!-- Card Body -->
                <div class="p-4 space-y-3 flex-1 text-xs">
                    
                    <!-- Location -->
                    <div class="flex items-start gap-2 bg-zinc-50 p-2.5 rounded-xl border border-zinc-200">
                        <i class="fa-solid fa-location-dot text-black text-sm mt-0.5 shrink-0"></i>
                        <div>
                            <p class="font-bold text-black">RW {{ $task->rw }} / RT {{ $task->rt }}</p>
                            <p class="text-zinc-600 text-[11px] leading-relaxed mt-0.5">{{ $task->address_detail }}</p>
                        </div>
                    </div>

                    <!-- Description of trash -->
                    <div>
                        <p class="text-[11px] font-bold text-zinc-500">Keluhan Sampah Warga:</p>
                        <p class="text-zinc-800 mt-0.5 bg-zinc-50 p-2.5 rounded-xl border border-zinc-200 italic line-clamp-3">
                            "{{ $task->description }}"
                        </p>
                    </div>

                    @if($task->admin_notes)
                        <div class="p-2.5 bg-zinc-100 rounded-xl border border-zinc-300 text-zinc-900 text-[11px]">
                            <p class="font-bold text-black flex items-center gap-1">
                                <i class="fa-solid fa-circle-info text-black"></i> Catatan Admin:
                            </p>
                            <p class="mt-0.5 leading-relaxed">{{ $task->admin_notes }}</p>
                        </div>
                    @endif

                    <!-- Photos Comparison -->
                    <div class="grid {{ $task->completion_photo ? 'grid-cols-2' : 'grid-cols-1' }} gap-2 pt-1">
                        <div>
                            <p class="text-[10px] font-bold text-zinc-500 mb-1">Foto Bukti Sampah:</p>
                            <a href="{{ $task->photo_evidence_url }}" target="_blank" class="block h-28 rounded-lg overflow-hidden border border-zinc-200 shadow-xs relative group">
                                <img src="{{ $task->photo_evidence_url }}" alt="Foto Sampah" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-[10px] font-semibold">
                                    <i class="fa-solid fa-magnifying-glass mr-1"></i> Perbesar
                                </div>
                            </a>
                        </div>

                        @if($task->completion_photo)
                            <div>
                                <p class="text-[10px] font-bold text-black mb-1">Foto Bukti Bersih:</p>
                                <a href="{{ $task->completion_photo_url }}" target="_blank" class="block h-28 rounded-lg overflow-hidden border-2 border-black shadow-xs relative group">
                                    <img src="{{ $task->completion_photo_url }}" alt="Foto Selesai" class="w-full h-full object-cover group-hover:scale-105 transition-transform">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-[10px] font-semibold">
                                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Selesai
                                    </div>
                                </a>
                            </div>
                        @endif
                    </div>

                    @if($task->completion_notes)
                        <div class="p-2.5 bg-zinc-50 dark:bg-zinc-950 rounded-xl border border-zinc-200 dark:border-zinc-800 text-zinc-900 dark:text-zinc-100 text-[11px]">
                            <p class="font-bold text-black dark:text-white">Catatan Penyelesaian Anda:</p>
                            <p class="mt-0.5 italic text-zinc-700 dark:text-zinc-300">"{{ $task->completion_notes }}"</p>
                        </div>
                    @endif

                    @if($task->rating)
                        <div class="p-2.5 bg-amber-50 dark:bg-amber-950/40 rounded-xl border border-amber-200 dark:border-amber-800 text-[11px]">
                            <div class="flex items-center justify-between">
                                <span class="font-bold text-amber-900 dark:text-amber-200">Ulasan & Rating Warga:</span>
                                <div class="text-amber-500">
                                    @for($i = 1; $i <= $task->rating; $i++)
                                        <i class="fa-solid fa-star"></i>
                                    @endfor
                                </div>
                            </div>
                            @if($task->feedback_notes)
                                <p class="text-zinc-700 dark:text-zinc-300 italic mt-1">"{{ $task->feedback_notes }}"</p>
                            @endif
                        </div>
                    @endif

                </div>

                <!-- Card Footer Action (Tombol Step 2 & Step 3) -->
                <div class="p-3 bg-zinc-50 dark:bg-zinc-950 border-t border-zinc-200 dark:border-zinc-800 space-y-2">
                    @if($task->status === 'processing')
                        @if(!$task->started_at)
                            <!-- Step 2: Tombol Mulai Tangani (Menuju Lokasi) -->
                            <form action="{{ route('petugas.tasks.start', $task) }}" method="POST">
                                @csrf
                                <button type="submit" 
                                        class="w-full py-2 px-3 rounded-xl bg-sky-600 hover:bg-sky-500 text-white font-extrabold text-xs shadow-xs transition-all flex items-center justify-center gap-1.5 cursor-pointer"
                                        title="Kirim notifikasi otomatis ke warga bahwa Anda sedang menuju lokasi">
                                    <i class="fa-solid fa-truck-fast"></i>
                                    <span>Mulai Tangani (Menuju Lokasi)</span>
                                </button>
                            </form>
                        @else
                            <div class="p-2 rounded-xl bg-sky-50 dark:bg-sky-950/40 border border-sky-200 dark:border-sky-800 text-[11px] text-sky-800 dark:text-sky-300 font-bold flex items-center justify-between">
                                <span class="flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-sky-500 animate-pulse"></span>
                                    <span>Sedang Menuju Lokasi</span>
                                </span>
                                <span class="text-[10px] text-sky-600 dark:text-sky-400 font-normal">
                                    {{ $task->started_at->format('H:i') }} WIB
                                </span>
                            </div>
                        @endif

                        <!-- Step 3: Tombol Selesai (Unggah Foto Bukti) -->
                        <button type="button" 
                                onclick="openCompleteModal('{{ $task->id }}', '{{ $task->ticket_number }}', 'RW {{ $task->rw }} / RT {{ $task->rt }}', '{{ addslashes($task->address_detail) }}')"
                                class="w-full py-2.5 px-4 rounded-xl bg-black hover:bg-zinc-800 text-white dark:bg-white dark:text-black dark:hover:bg-zinc-200 font-extrabold text-xs shadow-xs transition-all flex items-center justify-center gap-2 cursor-pointer">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Tandai Selesai (Unggah Bukti Bersih)</span>
                        </button>
                    @else
                        <div class="text-center py-1 text-xs text-black dark:text-white font-semibold flex items-center justify-center gap-1.5">
                            <i class="fa-solid fa-check-double text-emerald-600 dark:text-emerald-400"></i>
                            <span>Telah Selesai {{ $task->completed_at ? $task->completed_at->diffForHumans() : '' }}</span>
                        </div>
                    @endif

                    <a href="{{ route('petugas.tasks.show', $task) }}" 
                       class="block text-center text-[11px] font-bold text-zinc-500 hover:text-black dark:hover:text-white pt-1 transition-colors">
                        Lihat Detail Tugas Lengkap <i class="fa-solid fa-chevron-right text-[9px] ml-0.5"></i>
                    </a>
                </div>

            </div>
        @empty
            <div class="col-span-full py-16 text-center bg-white rounded-2xl border border-zinc-200 p-6">
                <div class="w-16 h-16 rounded-full bg-zinc-100 text-black flex items-center justify-center mx-auto text-2xl mb-3 border border-zinc-200">
                    <i class="fa-solid fa-list-check"></i>
                </div>
                <h4 class="text-base font-bold text-zinc-900">
                    {{ $tab === 'completed' ? 'Belum ada riwayat tugas yang selesai' : 'Tidak ada tugas penjemputan aktif saat ini' }}
                </h4>
                <p class="text-xs text-zinc-500 mt-1">
                    {{ $tab === 'completed' ? 'Tugas yang telah Anda selesaikan akan dicatat di sini.' : 'Bagus! Semua tugas di wilayah penugasan Anda telah tertangani.' }}
                </p>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $tasks->links() }}
    </div>

</div>

<!-- MODAL SELESAI & UPLOAD FOTO BUKTI BARU (PETUGAS LAPANGAN) -->
<div id="completeModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-xs hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-zinc-200 animate-fadeIn">
        
        <div class="flex items-center justify-between pb-4 border-b border-zinc-200">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-zinc-100 text-black flex items-center justify-center border border-zinc-200">
                    <i class="fa-solid fa-camera text-sm"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-black">Konfirmasi Penyelesaian Tugas</h3>
                    <p class="text-[11px] text-zinc-500">Tiket: <span id="modalCompleteTicket" class="font-mono font-bold text-black"></span></p>
                </div>
            </div>
            <button type="button" onclick="closeCompleteModal()" class="text-zinc-400 hover:text-black p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="completeForm" method="POST" action="" enctype="multipart/form-data" class="mt-4 space-y-4">
            @csrf

            <!-- Info Lokasi -->
            <div class="p-3 bg-zinc-50 rounded-xl border border-zinc-200 text-xs text-zinc-700 space-y-1">
                <div><strong>Wilayah:</strong> <span id="modalCompleteLocation" class="font-semibold text-black"></span></div>
                <div><strong>Alamat:</strong> <span id="modalCompleteAddress" class="text-zinc-600"></span></div>
            </div>

            <!-- Upload Foto Bukti Baru (Sampah Bersih / Sudah Diangkut) -->
            <div>
                <label class="block text-xs font-bold text-black mb-1.5">
                    Unggah Foto Bukti Baru (Sampah Bersih/Diangkut) <span class="text-rose-600">*</span>
                </label>
                
                <div class="border-2 border-dashed border-zinc-300 hover:border-black rounded-2xl p-4 text-center bg-zinc-50/50 hover:bg-zinc-50 transition-all cursor-pointer relative" onclick="document.getElementById('completion_photo').click()">
                    <input type="file" name="completion_photo" id="completion_photo" accept="image/*" required class="hidden" onchange="previewCompletionImage(event)">
                    
                    <div id="comp-upload-placeholder" class="space-y-1.5">
                        <div class="w-10 h-10 rounded-full bg-zinc-100 text-black flex items-center justify-center mx-auto text-lg border border-zinc-200">
                            <i class="fa-solid fa-camera"></i>
                        </div>
                        <p class="text-xs font-bold text-black">Klik untuk mengambil/memilih foto bukti bersih</p>
                        <p class="text-[10px] text-zinc-400">JPG, PNG, WEBP (Maksimal 5MB)</p>
                    </div>

                    <div id="comp-preview-container" class="hidden">
                        <img id="comp-preview-image" src="#" alt="Preview Foto Bersih" class="max-h-40 rounded-xl mx-auto shadow-md border border-zinc-200">
                        <p class="text-[11px] text-black font-semibold mt-1.5">
                            <i class="fa-solid fa-circle-check mr-1"></i> Foto terpilih. Klik untuk ganti.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Catatan Penyelesaian Petugas -->
            <div>
                <label for="completion_notes" class="block text-xs font-bold text-black mb-1.5">
                    Catatan Penyelesaian Petugas <span class="text-rose-600">*</span>
                </label>
                <textarea name="completion_notes" id="completion_notes" rows="2" required placeholder="Contoh: Sampah telah diangkut bersih menggunakan armada Tossa 01, area telah disapu..."
                          class="w-full px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none"></textarea>
            </div>

            <div class="p-3 bg-zinc-100 rounded-xl border border-zinc-200 text-[11px] text-zinc-800 flex items-start gap-2">
                <i class="fa-solid fa-circle-info text-black mt-0.5"></i>
                <span>Status pengaduan akan otomatis berubah menjadi <strong class="text-black">Completed</strong> dan warga dapat langsung melihat foto bukti ini.</span>
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-200">
                <button type="button" onclick="closeCompleteModal()" class="px-4 py-2 rounded-xl border border-zinc-300 text-zinc-700 hover:bg-zinc-100 text-xs font-semibold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-check text-xs"></i>
                    <span>Tandai Selesai</span>
                </button>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
    function openCompleteModal(id, ticket, location, address) {
        document.getElementById('modalCompleteTicket').innerText = '#' + ticket;
        document.getElementById('modalCompleteLocation').innerText = location;
        document.getElementById('modalCompleteAddress').innerText = address;
        document.getElementById('completeForm').action = '/petugas/tasks/' + id + '/complete';
        
        // Reset preview
        document.getElementById('completion_photo').value = '';
        document.getElementById('comp-preview-container').classList.add('hidden');
        document.getElementById('comp-upload-placeholder').classList.remove('hidden');
        document.getElementById('completion_notes').value = '';

        const modal = document.getElementById('completeModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCompleteModal() {
        const modal = document.getElementById('completeModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function previewCompletionImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('comp-preview-image').src = e.target.result;
                document.getElementById('comp-preview-container').classList.remove('hidden');
                document.getElementById('comp-upload-placeholder').classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
