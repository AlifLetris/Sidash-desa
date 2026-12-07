@extends('layouts.app')

@section('title', 'Dashboard Pengelolaan Pengaduan Desa')
@section('page_title', 'Kelola Pengaduan Sampah Desa')
@section('page_subtitle', 'Panel Admin Pengelola Desa: Pantau seluruh RW, tugaskan petugas lapangan, dan pantau status')

@section('content')
<div class="space-y-6">

    <!-- Metric Stat Cards (Minimalist Black & White) -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        
        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-500">Total Pengaduan</span>
                <span class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center text-sm font-black">
                    <i class="fa-solid fa-layer-group"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Semua RW 01 s.d 16</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-300 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-zinc-700">Perlu Diproses (Pending)</span>
                <span class="w-9 h-9 rounded-xl bg-zinc-100 text-black flex items-center justify-center text-sm font-black">
                    <i class="fa-solid fa-hourglass-start"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">{{ $stats['pending'] }}</p>
            <p class="text-[11px] text-zinc-500 mt-0.5">Menunggu penugasan petugas</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-300 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-zinc-700">Dalam Penanganan (Processing)</span>
                <span class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center text-sm font-black">
                    <i class="fa-solid fa-truck-fast"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">{{ $stats['processing'] }}</p>
            <p class="text-[11px] text-zinc-500 mt-0.5">Petugas lapangan aktif</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-300 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-zinc-700">Selesai Diangkut (Completed)</span>
                <span class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center text-sm font-black">
                    <i class="fa-solid fa-circle-check"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">{{ $stats['completed'] }}</p>
            <p class="text-[11px] text-zinc-500 mt-0.5">Sudah dibersihkan tuntas</p>
        </div>

    </div>

    <!-- Filter and Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-zinc-200 shadow-xs">
        <form method="GET" action="{{ route('admin.dashboard') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            
            <!-- Search Keyword -->
            <div class="relative">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-400 text-xs">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari tiket, nama warga, jalan..."
                       class="w-full pl-8 pr-3 py-2 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
            </div>

            <!-- Filter Status -->
            <div>
                <select name="status" onchange="this.form.submit()" class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                    <option value="">-- Semua Status --</option>
                    <option value="pending" {{ $statusFilter === 'pending' ? 'selected' : '' }}>Pending (Menunggu)</option>
                    <option value="processing" {{ $statusFilter === 'processing' ? 'selected' : '' }}>Processing (Sedang Diproses)</option>
                    <option value="completed" {{ $statusFilter === 'completed' ? 'selected' : '' }}>Completed (Selesai)</option>
                </select>
            </div>

            <!-- Filter RW (01 s.d 16) -->
            <div>
                <select name="rw" onchange="this.form.submit()" class="w-full px-3 py-2 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                    <option value="">-- Semua RW (01 s.d 16) --</option>
                    @for($i = 1; $i <= 16; $i++)
                        @php $rwPadded = str_pad($i, 2, '0', STR_PAD_LEFT); @endphp
                        <option value="{{ $rwPadded }}" {{ $rwFilter == $rwPadded ? 'selected' : '' }}>RW {{ $rwPadded }}</option>
                    @endfor
                </select>
            </div>

            <!-- Filter Actions -->
            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 px-3 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-xs transition-colors">
                    Terapkan
                </button>
                @if($search || $statusFilter || $rwFilter)
                    <a href="{{ route('admin.dashboard') }}" class="py-2 px-3 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-zinc-700 text-xs font-semibold transition-colors">
                        Reset
                    </a>
                @endif
            </div>

        </form>
    </div>

    <!-- Table of Complaints -->
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-zinc-100 flex items-center justify-between">
            <div>
                <h3 class="font-bold text-sm text-zinc-900">Daftar Seluruh Pengaduan Warga Desa</h3>
                <p class="text-xs text-zinc-500 mt-0.5">Mencakup laporan RW 01 s.d RW 16 beserta status dan petugas lapangan</p>
            </div>
            <span class="text-xs font-bold text-black bg-zinc-100 border border-zinc-300 px-3 py-1 rounded-lg">
                Total: {{ $complaints->total() }} Data
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-700">
                <thead class="bg-zinc-50 text-[11px] font-bold uppercase text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="py-3 px-4">No. Tiket & Tanggal</th>
                        <th class="py-3 px-4">Pelapor (Warga)</th>
                        <th class="py-3 px-4">Wilayah & Alamat</th>
                        <th class="py-3 px-4">Bukti Foto</th>
                        <th class="py-3 px-4">Keterangan</th>
                        <th class="py-3 px-4">Status & Petugas</th>
                        <th class="py-3 px-4 text-center">Aksi / Penugasan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($complaints as $complaint)
                        <tr class="hover:bg-zinc-50/80 transition-colors">
                            
                            <!-- No. Tiket & Waktu -->
                            <td class="py-3.5 px-4 font-mono">
                                <span class="font-bold text-black bg-zinc-100 px-2 py-0.5 rounded border border-zinc-300">
                                    #{{ $complaint->ticket_number }}
                                </span>
                                <div class="text-[10px] text-zinc-400 mt-1 font-sans">
                                    {{ $complaint->created_at->format('d/m/Y H:i') }} WIB
                                </div>
                            </td>

                            <!-- Pelapor Warga -->
                            <td class="py-3.5 px-4">
                                <p class="font-bold text-zinc-900">{{ $complaint->user->name ?? 'Warga' }}</p>
                                <p class="text-[11px] text-zinc-500">
                                    <i class="fa-brands fa-whatsapp text-black"></i> {{ $complaint->user->phone ?? '-' }}
                                </p>
                            </td>

                            <!-- Wilayah RW/RT & Alamat -->
                            <td class="py-3.5 px-4 max-w-[200px]">
                                <span class="inline-block font-bold text-white bg-black px-2 py-0.5 rounded mb-1">
                                    RW {{ $complaint->rw }} / RT {{ $complaint->rt }}
                                </span>
                                <p class="text-[11px] text-zinc-600 line-clamp-2">
                                    {{ $complaint->address_detail }}
                                </p>
                            </td>

                            <!-- Bukti Foto -->
                            <td class="py-3.5 px-4">
                                <a href="{{ $complaint->photo_evidence_url }}" target="_blank" class="block w-14 h-14 rounded-lg overflow-hidden border border-zinc-300 shadow-xs relative group">
                                    <img src="{{ $complaint->photo_evidence_url }}" alt="Foto Sampah" class="w-full h-full object-cover group-hover:scale-110 transition-transform">
                                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 flex items-center justify-center text-white text-[10px]">
                                        <i class="fa-solid fa-eye"></i>
                                    </div>
                                </a>
                            </td>

                            <!-- Keterangan -->
                            <td class="py-3.5 px-4 max-w-[220px]">
                                <p class="line-clamp-2 text-zinc-800 italic">"{{ $complaint->description }}"</p>
                                @if($complaint->admin_notes)
                                    <p class="text-[10px] text-zinc-600 mt-1 font-semibold">
                                        <i class="fa-solid fa-note-sticky mr-0.5"></i> Admin: {{ $complaint->admin_notes }}
                                    </p>
                                @endif
                            </td>

                            <!-- Status & Petugas -->
                            <td class="py-3.5 px-4">
                                @if($complaint->status === 'pending')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-zinc-100 text-zinc-800 border border-zinc-300">
                                        <span class="w-1.5 h-1.5 rounded-full bg-zinc-600 animate-pulse"></span>
                                        Pending
                                    </span>
                                @elseif($complaint->status === 'processing')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-zinc-900 text-white border border-zinc-700">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                        Processing
                                    </span>
                                    <div class="text-[11px] font-semibold text-black mt-1">
                                        <i class="fa-solid fa-truck-pickup text-zinc-700 mr-1"></i> {{ $complaint->officer->name ?? 'Petugas' }}
                                    </div>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-black text-white border border-black">
                                        <i class="fa-solid fa-circle-check text-white"></i> Completed
                                    </span>
                                    <div class="text-[11px] font-medium text-zinc-500 mt-1">
                                        Oleh: {{ $complaint->officer->name ?? 'Petugas' }}
                                    </div>
                                    @if($complaint->rating)
                                        <div class="mt-1 flex items-center gap-1 text-[10px] text-amber-500 font-black">
                                            <i class="fa-solid fa-star"></i>
                                            <span>{{ $complaint->rating }}/5 (Ulasan Warga)</span>
                                        </div>
                                    @endif
                                @endif
                            </td>

                            <!-- Tombol Aksi Minimalist Black & White -->
                            <td class="py-3.5 px-4 text-center whitespace-nowrap">
                                <div class="inline-flex items-center gap-1.5">
                                    @if($complaint->status === 'pending')
                                        <button type="button" 
                                                onclick="openAssignModal('{{ $complaint->id }}', '{{ $complaint->ticket_number }}', 'RW {{ $complaint->rw }} / RT {{ $complaint->rt }}', '{{ addslashes($complaint->address_detail) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-xs transition-all transform hover:scale-105 cursor-pointer">
                                            <i class="fa-solid fa-paper-plane text-[10px]"></i>
                                            <span>Proses</span>
                                        </button>
                                    @elseif($complaint->status === 'processing')
                                        <button type="button" 
                                                onclick="openAssignModal('{{ $complaint->id }}', '{{ $complaint->ticket_number }}', 'RW {{ $complaint->rw }} / RT {{ $complaint->rt }}', '{{ addslashes($complaint->address_detail) }}', '{{ $complaint->assigned_to }}', '{{ addslashes($complaint->admin_notes) }}')"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-black font-semibold text-xs border border-zinc-300 transition-colors cursor-pointer">
                                            <i class="fa-solid fa-arrows-rotate text-[10px]"></i>
                                            <span>Ubah Petugas</span>
                                        </button>
                                    @else
                                        <button type="button" 
                                                onclick="openDetailModal('{{ $complaint->ticket_number }}', 'RW {{ $complaint->rw }} / RT {{ $complaint->rt }}', '{{ $complaint->photo_evidence_url }}', '{{ $complaint->completion_photo_url }}', '{{ addslashes($complaint->completion_notes) }}', '{{ $complaint->completed_at ? $complaint->completed_at->format('d M Y H:i') : '' }}', '{{ $complaint->officer->name ?? '' }}')"
                                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg bg-zinc-900 hover:bg-black text-white font-semibold text-xs border border-zinc-700 transition-colors cursor-pointer">
                                            <i class="fa-solid fa-check-double text-[10px]"></i>
                                            <span>Lihat Bukti</span>
                                        </button>
                                    @endif

                                    <a href="{{ route('admin.complaints.show', $complaint) }}" 
                                       class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-zinc-100 hover:bg-zinc-200 text-zinc-800 text-xs font-bold border border-zinc-300 transition-colors"
                                       title="Tinjau Detail Lengkap & Riwayat Status">
                                        <i class="fa-solid fa-up-right-from-square text-[10px]"></i>
                                        <span class="hidden sm:inline">Detail</span>
                                    </a>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-12 text-center text-zinc-400">
                                <i class="fa-solid fa-inbox text-3xl mb-2 block text-zinc-300"></i>
                                Tidak ada pengaduan yang sesuai filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-4 border-t border-zinc-100">
            {{ $complaints->links() }}
        </div>

    </div>

</div>

<!-- MODAL PENUGASAN PETUGAS ("TOMBOL PROSES") Minimalist Black & White -->
<div id="assignModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-zinc-300 animate-fadeIn">
        
        <div class="flex items-center justify-between pb-4 border-b border-zinc-200">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                    <i class="fa-solid fa-truck-pickup text-sm"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-zinc-900">Proses & Tugaskan Petugas</h3>
                    <p class="text-[11px] text-zinc-500">Tiket: <span id="modalTicket" class="font-mono font-bold text-black"></span></p>
                </div>
            </div>
            <button type="button" onclick="closeAssignModal()" class="text-zinc-400 hover:text-black p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form id="assignForm" method="POST" action="" class="mt-4 space-y-4">
            @csrf

            <!-- Info Wilayah Pengaduan -->
            <div class="p-3 bg-zinc-50 rounded-xl border border-zinc-200 text-xs text-zinc-700 space-y-1">
                <div><strong>Wilayah:</strong> <span id="modalLocation"></span></div>
                <div><strong>Alamat:</strong> <span id="modalAddress" class="text-zinc-600"></span></div>
            </div>

            <!-- Pilih Petugas Lapangan -->
            <div>
                <label for="officer_id" class="block text-xs font-bold text-zinc-800 mb-1.5">
                    Pilih Petugas Lapangan / Armada <span class="text-rose-500">*</span>
                </label>
                <select name="officer_id" id="officer_id" required class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                    <option value="">-- Pilih Petugas yang Bertugas --</option>
                    @foreach($officers as $officer)
                        <option value="{{ $officer->id }}">
                            {{ $officer->name }} ({{ $officer->schedule_days ?: 'Jadwal Fleksibel' }} | {{ $officer->assigned_rw ?: 'Semua Wilayah' }})
                        </option>
                    @endforeach
                </select>
                <span class="text-[11px] text-zinc-400 mt-1 block">Petugas yang dipilih akan menerima tugas di akun & notifikasinya.</span>
            </div>

            <!-- Catatan Admin untuk Petugas -->
            <div>
                <label for="admin_notes" class="block text-xs font-bold text-zinc-800 mb-1.5">
                    Instruksi / Catatan Tambahan Admin
                </label>
                <textarea name="admin_notes" id="admin_notes" rows="2" placeholder="Contoh: Bawa armada Tossa 01, sampah basah di depan gang..."
                          class="w-full px-3.5 py-2 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none"></textarea>
            </div>

            <!-- Auto Notification Callout Minimalist -->
            <div class="p-3.5 bg-zinc-100 rounded-xl border border-zinc-300 text-xs text-zinc-800 space-y-1">
                <div class="font-bold flex items-center gap-1.5 text-black">
                    <i class="fa-solid fa-bolt"></i>
                    <span>Otomasi Notifikasi Sistem SIDASH:</span>
                </div>
                <p class="text-[11px] text-zinc-600 leading-relaxed">
                    Saat tombol <strong>Proses & Tugaskan</strong> diklik, sistem secara otomatis:
                </p>
                <ul class="text-[11px] text-zinc-600 list-disc list-inside space-y-0.5">
                    <li>Mengirim pesan <strong>WhatsApp Gateway API</strong> (Fonnte/Wablas) ke HP petugas.</li>
                    <li>Mengirim <strong>Email Penugasan</strong> otomatis ke inbox email petugas.</li>
                    <li>Mengubah status tiket menjadi <strong class="text-black">Processing</strong>.</li>
                </ul>
            </div>

            <!-- Modal Action Buttons -->
            <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-200">
                <button type="button" onclick="closeAssignModal()" class="px-4 py-2 rounded-xl border border-zinc-300 text-zinc-600 hover:bg-zinc-100 text-xs font-semibold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-paper-plane text-xs"></i>
                    <span>Proses & Kirim Notifikasi</span>
                </button>
            </div>

        </form>

    </div>
</div>

<!-- MODAL LIHAT HASIL (BUKTI SEBELUM & SESUDAH) -->
<div id="detailModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-xl w-full p-6 shadow-2xl border border-zinc-300 animate-fadeIn">
        <div class="flex items-center justify-between pb-3 border-b border-zinc-200">
            <h3 class="font-bold text-sm text-zinc-900">Bukti Penyelesaian Pengangkutan Sampah</h3>
            <button type="button" onclick="closeDetailModal()" class="text-zinc-400 hover:text-black p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <div class="mt-4 space-y-4 text-xs">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="font-bold text-zinc-600 mb-1">Foto Bukti Sampah (Sebelum):</p>
                    <img id="detailPhotoBefore" src="" alt="Sebelum" class="w-full h-40 object-cover rounded-xl border border-zinc-300">
                </div>
                <div>
                    <p class="font-bold text-black mb-1">Foto Bukti Bersih (Sesudah):</p>
                    <img id="detailPhotoAfter" src="" alt="Sesudah" class="w-full h-40 object-cover rounded-xl border-2 border-black">
                </div>
            </div>

            <div class="p-3 bg-zinc-50 rounded-xl border border-zinc-200">
                <p class="font-bold text-zinc-800">Catatan Penyelesaian Petugas:</p>
                <p id="detailNotes" class="italic text-zinc-600 mt-1"></p>
                <div class="mt-2 text-[11px] text-zinc-500 flex justify-between">
                    <span>Petugas: <strong id="detailOfficer" class="text-black"></strong></span>
                    <span>Selesai: <strong id="detailCompletedAt" class="text-black"></strong></span>
                </div>
            </div>
        </div>

        <div class="mt-5 text-right">
            <button type="button" onclick="closeDetailModal()" class="px-4 py-2 rounded-xl bg-zinc-100 hover:bg-zinc-200 text-black font-semibold text-xs border border-zinc-300">
                Tutup
            </button>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function openAssignModal(id, ticket, location, address, officerId = '', notes = '') {
        document.getElementById('modalTicket').innerText = '#' + ticket;
        document.getElementById('modalLocation').innerText = location;
        document.getElementById('modalAddress').innerText = address;
        document.getElementById('assignForm').action = '/admin/complaints/' + id + '/assign';
        
        if (officerId) {
            document.getElementById('officer_id').value = officerId;
        } else {
            document.getElementById('officer_id').value = '';
        }
        
        document.getElementById('admin_notes').value = notes || '';
        
        const modal = document.getElementById('assignModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeAssignModal() {
        const modal = document.getElementById('assignModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    function openDetailModal(ticket, location, photoBefore, photoAfter, notes, completedAt, officer) {
        document.getElementById('detailPhotoBefore').src = photoBefore;
        document.getElementById('detailPhotoAfter').src = photoAfter;
        document.getElementById('detailNotes').innerText = notes || 'Tidak ada catatan khusus.';
        document.getElementById('detailCompletedAt').innerText = completedAt;
        document.getElementById('detailOfficer').innerText = officer;

        const modal = document.getElementById('detailModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeDetailModal() {
        const modal = document.getElementById('detailModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
