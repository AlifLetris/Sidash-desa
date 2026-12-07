@extends('layouts.app')

@section('title', 'Manajemen Petugas Lapangan')
@section('page_title', 'Kelola Petugas Lapangan')
@section('page_subtitle', 'Pendaftaran khusus akun petugas lapangan oleh Admin Desa dan pemantauan beban tugas')

@section('content')
<div class="space-y-6">

    <!-- Stat Summary Cards (Minimalist Black & White) -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        
        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-semibold text-zinc-500">Total Petugas Lapangan</span>
                <span class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-users"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">{{ $stats['total_officers'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Didaftarkan oleh Admin Desa</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-zinc-700">Tugas Aktif Petugas</span>
                <span class="w-9 h-9 rounded-xl bg-zinc-900 text-white flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-truck-fast"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">{{ $stats['total_active_tasks'] }}</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">Sedang dalam penanganan lapangan</p>
        </div>

        <div class="p-5 rounded-2xl bg-white border border-zinc-200 shadow-xs">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-zinc-700">Cakupan Wilayah Desa</span>
                <span class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center text-sm font-bold">
                    <i class="fa-solid fa-map-location-dot"></i>
                </span>
            </div>
            <p class="text-3xl font-black text-black mt-2">16 RW</p>
            <p class="text-[11px] text-zinc-400 mt-0.5">RW 01 s.d RW 16 terbagi tugas</p>
        </div>

    </div>

    <!-- Action & Search Bar -->
    <div class="bg-white p-4 rounded-2xl border border-zinc-200 shadow-xs flex flex-col sm:flex-row items-center justify-between gap-4">
        
        <form method="GET" action="{{ route('admin.officers.index') }}" class="flex items-center gap-2 w-full sm:w-80">
            <div class="relative w-full">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-zinc-400 text-xs">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </span>
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, no HP, RW..."
                       class="w-full pl-8 pr-3 py-2 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
            </div>
            @if($search)
                <a href="{{ route('admin.officers.index') }}" class="p-2 text-zinc-400 hover:text-black">
                    <i class="fa-solid fa-xmark"></i>
                </a>
            @endif
        </form>

        <button type="button" onclick="openCreateOfficerModal()" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-black text-xs shadow-md transition-all">
            <i class="fa-solid fa-user-plus"></i>
            <span>Daftarkan Petugas Baru</span>
        </button>

    </div>

    <!-- Notice Box: Rule Pendaftaran -->
    <div class="p-4 rounded-2xl bg-zinc-100 border border-zinc-300 text-zinc-900 text-xs flex items-start gap-3">
        <div class="w-8 h-8 rounded-lg bg-black text-white flex items-center justify-center shrink-0 mt-0.5 font-bold">
            <i class="fa-solid fa-shield-halved"></i>
        </div>
        <div class="flex-1 leading-relaxed">
            <p class="font-bold text-black">Aturan Keamanan Sistem Manajemen Petugas:</p>
            <p class="text-[11px] text-zinc-600 mt-0.5">
                Masyarakat umum hanya dapat mendaftar sebagai warga melalui registrasi publik. Akun <strong>Petugas Lapangan</strong> hanya dapat dibuat secara resmi oleh Admin Desa melalui form ini untuk menjaga validitas dan tanggung jawab armada kebersihan desa.
            </p>
        </div>
    </div>

    <!-- Officers Table -->
    <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
        
        <div class="p-5 border-b border-zinc-100 flex items-center justify-between">
            <h3 class="font-bold text-sm text-zinc-900">Daftar Petugas Armada Kebersihan Desa</h3>
            <span class="text-xs font-bold text-black bg-zinc-100 border border-zinc-300 px-3 py-1 rounded-lg">
                Total: {{ $officers->total() }} Petugas
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs text-zinc-600">
                <thead class="bg-zinc-50 text-[11px] font-bold uppercase text-zinc-500 border-b border-zinc-200">
                    <tr>
                        <th class="py-3 px-4">Nama Petugas Lapangan</th>
                        <th class="py-3 px-4">Kontak (WhatsApp & Email)</th>
                        <th class="py-3 px-4">Wilayah RW Binaan</th>
                        <th class="py-3 px-4 text-center">Beban Tugas Aktif</th>
                        <th class="py-3 px-4 text-center">Tugas Selesai</th>
                        <th class="py-3 px-4 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse($officers as $officer)
                        <tr class="hover:bg-zinc-50/80 transition-colors">
                            
                            <!-- Nama & Avatar -->
                            <td class="py-3.5 px-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 rounded-xl bg-black text-white font-black flex items-center justify-center text-sm shadow-xs shrink-0">
                                        {{ strtoupper(substr($officer->name, 0, 1)) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-zinc-900">{{ $officer->name }}</p>
                                        <span class="inline-flex items-center gap-1 text-[10px] text-zinc-700 bg-zinc-100 px-2 py-0.5 rounded border border-zinc-200 font-semibold mt-0.5">
                                            <i class="fa-solid fa-truck-pickup text-[9px]"></i> Petugas Lapangan
                                        </span>
                                    </div>
                                </div>
                            </td>

                            <!-- Kontak WA & Email -->
                            <td class="py-3.5 px-4">
                                <p class="text-zinc-900 font-medium flex items-center gap-1.5">
                                    <i class="fa-brands fa-whatsapp text-black text-sm"></i>
                                    @if($officer->phone)
                                        <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $officer->phone) }}" target="_blank" class="hover:underline font-semibold text-black">
                                            {{ $officer->phone }}
                                        </a>
                                    @else
                                        <span class="text-zinc-400">-</span>
                                    @endif
                                </p>
                                <p class="text-[11px] text-zinc-400 mt-0.5 flex items-center gap-1.5">
                                    <i class="fa-regular fa-envelope text-zinc-400"></i> {{ $officer->email }}
                                </p>
                            </td>

                            <!-- Wilayah RW & Jadwal Hari -->
                            <td class="py-3.5 px-4">
                                <div class="flex flex-col gap-1 items-start">
                                    @if($officer->schedule_days)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md bg-emerald-50 text-emerald-800 border border-emerald-200 font-bold text-[11px]">
                                            <i class="fa-regular fa-calendar-check text-emerald-600"></i>
                                            {{ $officer->schedule_days }}
                                        </span>
                                    @endif
                                    <span class="px-2.5 py-1 rounded-lg bg-zinc-100 text-black font-bold border border-zinc-300 text-xs">
                                        {{ $officer->assigned_rw ?: 'Semua Wilayah RW' }}
                                    </span>
                                </div>
                            </td>

                            <!-- Beban Tugas Aktif (Processing) -->
                            <td class="py-3.5 px-4 text-center">
                                @if($officer->active_tasks_count > 0)
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-black text-white">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span>
                                        {{ $officer->active_tasks_count }} Tugas
                                    </span>
                                @else
                                    <span class="text-zinc-400 text-xs font-medium">0 Tugas</span>
                                @endif
                            </td>

                            <!-- Tugas Selesai -->
                            <td class="py-3.5 px-4 text-center">
                                <span class="font-bold text-black bg-zinc-100 px-2.5 py-1 rounded-full border border-zinc-300 text-xs">
                                    {{ $officer->completed_tasks_count }} Selesai
                                </span>
                            </td>

                            <!-- Aksi -->
                            <td class="py-3.5 px-4 text-center">
                                <form action="{{ route('admin.officers.destroy', $officer) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun petugas {{ $officer->name }}?');" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 rounded-lg text-zinc-400 hover:text-black hover:bg-zinc-100 transition-colors" title="Hapus Petugas">
                                        <i class="fa-regular fa-trash-can text-sm"></i>
                                    </button>
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-12 text-center text-zinc-400">
                                <i class="fa-solid fa-users-slash text-3xl mb-2 block text-zinc-300"></i>
                                Belum ada petugas lapangan yang didaftarkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-zinc-100">
            {{ $officers->links() }}
        </div>

    </div>

</div>

<!-- MODAL TAMBAH PETUGAS LAPANGAN BARU OLEH ADMIN (Minimalist Black & White) -->
<div id="createOfficerModal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden items-center justify-center p-4">
    <div class="bg-white rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-zinc-300 animate-fadeIn">
        
        <div class="flex items-center justify-between pb-4 border-b border-zinc-200">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-black text-white flex items-center justify-center font-bold">
                    <i class="fa-solid fa-user-plus text-sm"></i>
                </div>
                <div>
                    <h3 class="font-bold text-sm text-zinc-900">Pendaftaran Akun Petugas Lapangan</h3>
                    <p class="text-[11px] text-zinc-500">Khusus didaftarkan oleh Admin Pengelola Desa</p>
                </div>
            </div>
            <button type="button" onclick="closeCreateOfficerModal()" class="text-zinc-400 hover:text-black p-1">
                <i class="fa-solid fa-xmark text-base"></i>
            </button>
        </div>

        <form method="POST" action="{{ route('admin.officers.store') }}" class="mt-4 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-zinc-800 mb-1.5">
                    Nama Lengkap Petugas <span class="text-rose-500">*</span>
                </label>
                <input type="text" name="name" id="name" required placeholder="Contoh: Budi Santoso (Koordinator RW 01 - 04)"
                       class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="email" class="block text-xs font-bold text-zinc-800 mb-1.5">
                        Alamat Email Login <span class="text-rose-500">*</span>
                    </label>
                    <input type="email" name="email" id="email" required placeholder="petugas@sidash.desa.id"
                           class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-zinc-800 mb-1.5">
                        No. WhatsApp / HP <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="phone" id="phone" required placeholder="081234567890"
                           class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                    <span class="text-[10px] text-zinc-400 mt-0.5 block">Digunakan untuk notifikasi WA otomatis saat penugasan</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label for="schedule_days" class="block text-xs font-bold text-zinc-800 mb-1.5">
                        Jadwal Hari Pengambilan
                    </label>
                    <select name="schedule_days" id="schedule_days" class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                        <option value="">-- Pilih Jadwal Hari --</option>
                        <option value="Senin & Kamis">Senin &amp; Kamis</option>
                        <option value="Selasa & Jumat">Selasa &amp; Jumat</option>
                        <option value="Rabu & Sabtu">Rabu &amp; Sabtu</option>
                        <option value="Setiap Hari">Setiap Hari</option>
                    </select>
                </div>

                <div>
                    <label for="assigned_rw" class="block text-xs font-bold text-zinc-800 mb-1.5">
                        Wilayah Binaan / Tugas RW <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" name="assigned_rw" id="assigned_rw" required placeholder="Contoh: RW 01, 02, 03"
                           class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-zinc-800 mb-1.5">
                    Kata Sandi Awal Akun <span class="text-rose-500">*</span>
                </label>
                <input type="password" name="password" id="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none">
            </div>

            <div class="p-3 bg-zinc-100 rounded-xl border border-zinc-200 text-[11px] text-zinc-800">
                <i class="fa-solid fa-circle-check text-black mr-1"></i>
                Akun ini otomatis disimpan dengan <strong>role: petugas</strong> dan langsung dapat login untuk menerima tugas.
            </div>

            <div class="flex items-center justify-end gap-2 pt-3 border-t border-zinc-200">
                <button type="button" onclick="closeCreateOfficerModal()" class="px-4 py-2 rounded-xl border border-zinc-300 text-zinc-600 hover:bg-zinc-100 text-xs font-semibold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-md flex items-center gap-2">
                    <i class="fa-solid fa-save text-xs"></i>
                    <span>Simpan & Daftarkan Petugas</span>
                </button>
            </div>

        </form>

    </div>
</div>

@push('scripts')
<script>
    function openCreateOfficerModal() {
        const modal = document.getElementById('createOfficerModal');
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function closeCreateOfficerModal() {
        const modal = document.getElementById('createOfficerModal');
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
</script>
@endpush
@endsection
