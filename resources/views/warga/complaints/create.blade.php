@extends('layouts.app')

@section('title', 'Form Lapor Sampah Belum Diambil')
@section('page_title', 'Form Lapor Sampah')
@section('page_subtitle', 'Sampaikan laporan jika sampah di jadwal wilayah Anda belum terangkut oleh armada')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Column (2 Cols) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
                
                <div class="p-6 border-b border-zinc-100 bg-zinc-50/70">
                    <h2 class="text-base font-black text-zinc-900 flex items-center gap-2">
                        <i class="fa-solid fa-file-circle-exclamation text-black"></i>
                        <span>Isi Formulir Pengaduan Sampah</span>
                    </h2>
                    <p class="text-xs text-zinc-500 mt-1">Data ini akan diteruskan ke Admin Desa untuk segera menugaskan Petugas Lapangan.</p>
                </div>

                <form action="{{ route('warga.complaints.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-5">
                    @csrf

                    <!-- Pilihan RW 01 s.d RW 16 & RT -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="rw" class="block text-xs font-bold text-zinc-800 mb-1.5">
                                Pilih Wilayah RW <span class="text-rose-500">*</span>
                            </label>
                            <select name="rw" id="rw" required class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                                <option value="">-- Pilih RW (01 s.d 16) --</option>
                                @foreach($rwList as $rwItem)
                                    <option value="{{ $rwItem }}" {{ (old('rw', request('rw')) == $rwItem) ? 'selected' : '' }}>
                                        RW {{ $rwItem }}
                                    </option>
                                @endforeach
                            </select>
                            <span class="text-[11px] text-zinc-400 mt-1 block">Mencakup wilayah RW 01 hingga RW 16</span>
                        </div>

                        <div>
                            <label for="rt" class="block text-xs font-bold text-zinc-800 mb-1.5">
                                Nomor RT <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="rt" id="rt" value="{{ old('rt') }}" required placeholder="Contoh: 03"
                                   class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                            <span class="text-[11px] text-zinc-400 mt-1 block">Tulis nomor RT domisili/lokasi</span>
                        </div>
                    </div>

                    <!-- Detail Alamat / Titik Sampah -->
                    <div>
                        <label for="address_detail" class="block text-xs font-bold text-zinc-800 mb-1.5">
                            Detail Alamat & Titik Penumpukan <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="address_detail" id="address_detail" rows="2" required placeholder="Contoh: Jl. Mawar No. 12, Gang 2 (depan Pos Ronda / samping warung Bu Siti)"
                                  class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">{{ old('address_detail') }}</textarea>
                        <span class="text-[11px] text-zinc-400 mt-0.5 block">Berikan patokan yang jelas agar petugas armada cepat menemukan lokasi.</span>
                    </div>

                    <!-- Upload Foto Bukti Sampah -->
                    <div>
                        <label class="block text-xs font-bold text-zinc-800 mb-1.5">
                            Upload Foto Bukti Sampah <span class="text-rose-500">*</span>
                        </label>
                        
                        <div class="border-2 border-dashed border-zinc-300 hover:border-black rounded-2xl p-5 text-center bg-zinc-50 hover:bg-zinc-100 transition-all cursor-pointer relative" onclick="document.getElementById('photo_evidence').click()">
                            <input type="file" name="photo_evidence" id="photo_evidence" accept="image/*" required class="hidden" onchange="previewComplaintImage(event)">
                            
                            <div id="upload-placeholder" class="space-y-2">
                                <div class="w-12 h-12 rounded-full bg-black text-white flex items-center justify-center mx-auto text-xl">
                                    <i class="fa-solid fa-camera"></i>
                                </div>
                                <p class="text-xs font-bold text-zinc-800">Klik untuk memilih atau mengambil foto bukti</p>
                                <p class="text-[11px] text-zinc-500">Format: JPG, PNG, WEBP (Maksimal 5MB)</p>
                            </div>

                            <div id="preview-container" class="hidden mt-2">
                                <img id="preview-image" src="#" alt="Preview Foto Bukti" class="max-h-48 rounded-xl mx-auto shadow-md border border-zinc-200">
                                <p class="text-xs text-black font-bold mt-2">
                                    <i class="fa-solid fa-circle-check mr-1"></i> Foto terpilih. Klik kembali untuk mengubah.
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Keterangan / Deskripsi Pengaduan -->
                    <div>
                        <label for="description" class="block text-xs font-bold text-zinc-800 mb-1.5">
                            Keterangan Lengkap Keluhan <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="description" id="description" rows="4" required minlength="10" placeholder="Jelaskan kondisi tumpukan sampah, berapa lama belum terangkut, jenis sampah (misal: plastik/organik bau/ranting), dan informasi lain..."
                                  class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">{{ old('description') }}</textarea>
                        <span class="text-[11px] text-zinc-400 mt-0.5 block">Minimal 10 karakter. Jelaskan sejelas mungkin.</span>
                    </div>

                    <!-- Submit Button Minimalist Black & White -->
                    <div class="pt-3 border-t border-zinc-100 flex items-center justify-between gap-3">
                        <a href="{{ route('warga.schedules.index') }}" class="px-4 py-2.5 rounded-xl border border-zinc-300 text-zinc-700 hover:bg-zinc-100 text-xs font-semibold transition-all">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-md transition-all flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Kirim Laporan Pengaduan</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- Sidebar Guidelines (1 Col) -->
        <div class="space-y-5">
            
            <!-- Info Box Alur Pelaporan Minimalist -->
            <div class="bg-black text-white rounded-2xl p-5 shadow-sm border border-zinc-800">
                <div class="flex items-center gap-2 text-zinc-300 font-bold text-xs uppercase tracking-wider mb-3">
                    <i class="fa-solid fa-route"></i>
                    <span>Alur Penanganan Laporan</span>
                </div>
                
                <ol class="space-y-4 text-xs">
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-black font-black flex items-center justify-center shrink-0 text-[11px]">1</span>
                        <div>
                            <p class="font-bold text-white">Warga Mengirim Laporan</p>
                            <p class="text-zinc-400 mt-0.5 text-[11px]">Status awal menjadi <strong class="text-zinc-200">Pending</strong>.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-black font-black flex items-center justify-center shrink-0 text-[11px]">2</span>
                        <div>
                            <p class="font-bold text-white">Admin Menugaskan Petugas</p>
                            <p class="text-zinc-400 mt-0.5 text-[11px]">Status berubah menjadi <strong class="text-zinc-200">Processing</strong>. Petugas menerima notifikasi WhatsApp & Email.</p>
                        </div>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="w-6 h-6 rounded-full bg-white text-black font-black flex items-center justify-center shrink-0 text-[11px]">3</span>
                        <div>
                            <p class="font-bold text-white">Petugas Mengangkut & Unggah Bukti</p>
                            <p class="text-zinc-400 mt-0.5 text-[11px]">Petugas mengunggah foto bersih dan status berubah <strong class="text-zinc-200">Completed</strong>.</p>
                        </div>
                    </li>
                </ol>
            </div>

            <!-- Petunjuk Pengambilan Foto -->
            <div class="bg-white rounded-2xl p-5 border border-zinc-200 shadow-xs text-xs space-y-2.5">
                <h4 class="font-bold text-zinc-900 flex items-center gap-2">
                    <i class="fa-solid fa-lightbulb text-black"></i>
                    <span>Tips Pengambilan Foto Bukti</span>
                </h4>
                <ul class="space-y-2 text-zinc-600 list-disc list-inside text-[11px] leading-relaxed">
                    <li>Ambil foto dengan pencahayaan yang cukup jelas.</li>
                    <li>Sertakan sedikit latar belakang patokan rumah atau jalan.</li>
                    <li>Pastikan foto tidak buram agar lokasi mudah dikenali petugas.</li>
                </ul>
            </div>

        </div>

    </div>

</div>

@push('scripts')
<script>
    function previewComplaintImage(event) {
        const input = event.target;
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-image').src = e.target.result;
                document.getElementById('preview-container').classList.remove('hidden');
                document.getElementById('upload-placeholder').classList.add('hidden');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
