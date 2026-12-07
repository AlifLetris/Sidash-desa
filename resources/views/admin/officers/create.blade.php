@extends('layouts.app')

@section('title', 'Pendaftaran Petugas Lapangan Baru')
@section('page_title', 'Tambah Petugas Lapangan')
@section('page_subtitle', 'Form khusus Admin Desa untuk mendaftarkan akun armada kebersihan')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
        
        <div class="p-6 border-b border-zinc-200 bg-zinc-50 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-black flex items-center gap-2">
                    <i class="fa-solid fa-user-plus text-black"></i>
                    <span>Daftarkan Akun Petugas Lapangan</span>
                </h2>
                <p class="text-xs text-zinc-500 mt-1">Petugas tidak dapat mendaftar sendiri dan wajib didaftarkan oleh Admin Desa.</p>
            </div>
            <a href="{{ route('admin.officers.index') }}" class="px-3.5 py-1.5 rounded-xl border border-zinc-300 text-xs text-zinc-700 hover:bg-zinc-100 font-semibold">
                <i class="fa-solid fa-arrow-left mr-1"></i> Kembali
            </a>
        </div>

        <form method="POST" action="{{ route('admin.officers.store') }}" class="p-6 space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-xs font-bold text-black mb-1.5">
                    Nama Lengkap Petugas <span class="text-rose-600">*</span>
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}" required placeholder="Contoh: Budi Santoso (Koordinator Armada Barat)"
                       class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="email" class="block text-xs font-bold text-black mb-1.5">
                        Alamat Email Akun <span class="text-rose-600">*</span>
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required placeholder="petugas@sidash.desa.id"
                           class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none">
                </div>

                <div>
                    <label for="phone" class="block text-xs font-bold text-black mb-1.5">
                        Nomor WhatsApp / HP <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" required placeholder="081234567890"
                           class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none">
                    <span class="text-[10px] text-zinc-400 mt-1 block">Diperlukan untuk notifikasi penugasan WhatsApp</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="schedule_days" class="block text-xs font-bold text-black mb-1.5">
                        Jadwal Hari Pengambilan
                    </label>
                    <select name="schedule_days" id="schedule_days"
                            class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none">
                        <option value="">-- Pilih Jadwal Hari --</option>
                        <option value="Senin & Kamis" {{ old('schedule_days') === 'Senin & Kamis' ? 'selected' : '' }}>Senin &amp; Kamis</option>
                        <option value="Selasa & Jumat" {{ old('schedule_days') === 'Selasa & Jumat' ? 'selected' : '' }}>Selasa &amp; Jumat</option>
                        <option value="Rabu & Sabtu" {{ old('schedule_days') === 'Rabu & Sabtu' ? 'selected' : '' }}>Rabu &amp; Sabtu</option>
                        <option value="Setiap Hari" {{ old('schedule_days') === 'Setiap Hari' ? 'selected' : '' }}>Setiap Hari</option>
                    </select>
                    <span class="text-[10px] text-zinc-400 mt-1 block">Hari rutin pengangkutan sampah petugas</span>
                </div>

                <div>
                    <label for="assigned_rw" class="block text-xs font-bold text-black mb-1.5">
                        Wilayah RW Binaan / Tugas <span class="text-rose-600">*</span>
                    </label>
                    <input type="text" name="assigned_rw" id="assigned_rw" value="{{ old('assigned_rw') }}" required placeholder="Contoh: RW 01, 02, 03"
                           class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none">
                    <span class="text-[10px] text-zinc-400 mt-1 block">Wilayah tanggung jawab pengangkutan sampah</span>
                </div>
            </div>

            <div>
                <label for="password" class="block text-xs font-bold text-black mb-1.5">
                    Kata Sandi Akun <span class="text-rose-600">*</span>
                </label>
                <input type="password" name="password" id="password" required minlength="6" placeholder="Minimal 6 karakter"
                       class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-xs text-black focus:ring-2 focus:ring-black focus:border-black focus:outline-none">
            </div>

            <div class="pt-4 border-t border-zinc-200 flex items-center justify-end gap-3">
                <a href="{{ route('admin.officers.index') }}" class="px-4 py-2.5 rounded-xl border border-zinc-300 text-zinc-700 hover:bg-zinc-100 text-xs font-semibold">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-xs flex items-center gap-2">
                    <i class="fa-solid fa-save"></i>
                    <span>Daftarkan Akun Petugas</span>
                </button>
            </div>

        </form>

    </div>

</div>
@endsection
