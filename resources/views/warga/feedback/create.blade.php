@extends('layouts.app')

@section('title', 'Kritik dan Saran Warga')
@section('page_title', 'Kritik & Saran')
@section('page_subtitle', 'Sampaikan masukan, apresiasi, atau evaluasi pelayanan pengelolaan sampah desa')

@section('content')
<div class="max-w-4xl mx-auto">

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Form Column (2 Cols) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl border border-zinc-200 shadow-xs overflow-hidden">
                
                <div class="p-6 border-b border-zinc-100 bg-zinc-50/70">
                    <h2 class="text-base font-black text-zinc-900 flex items-center gap-2">
                        <i class="fa-solid fa-comments text-black"></i>
                        <span>Formulir Kritik & Saran</span>
                    </h2>
                    <p class="text-xs text-zinc-500 mt-1">
                        Suara Anda sangat berarti bagi perbaikan kualitas armada kebersihan dan kenyamanan lingkungan desa.
                    </p>
                </div>

                <form action="{{ route('warga.feedback.store') }}" method="POST" class="p-6 space-y-5">
                    @csrf

                    <!-- Rating Bintang Pelayanan Minimalist Black & White -->
                    <div>
                        <label class="block text-xs font-bold text-zinc-800 mb-2">
                            Tingkat Kepuasan Pelayanan Kebersihan Desa <span class="text-rose-500">*</span>
                        </label>
                        <div class="flex items-center gap-2">
                            @for($i = 1; $i <= 5; $i++)
                                <label class="cursor-pointer">
                                    <input type="radio" name="rating" value="{{ $i }}" {{ old('rating', 5) == $i ? 'checked' : '' }} class="sr-only peer">
                                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-xl border border-zinc-300 bg-zinc-50 text-zinc-500 peer-checked:bg-black peer-checked:text-white peer-checked:border-black font-black text-sm transition-all hover:bg-zinc-200">
                                        <i class="fa-solid fa-star mr-1"></i> {{ $i }}
                                    </span>
                                </label>
                            @endfor
                            <span class="text-xs text-zinc-500 ml-2">(1 = Kurang, 5 = Sangat Memuaskan)</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-xs font-bold text-zinc-800 mb-1.5">
                                Nama Lengkap <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name ?? '') }}" required
                                   class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-bold text-zinc-800 mb-1.5">
                                Alamat Email <span class="text-rose-500">*</span>
                            </label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email ?? '') }}" required
                                   class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="phone" class="block text-xs font-bold text-zinc-800 mb-1.5">
                                No. WhatsApp / Telepon
                            </label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone ?? '') }}" placeholder="081234567890"
                                   class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                        </div>

                        <div>
                            <label for="category" class="block text-xs font-bold text-zinc-800 mb-1.5">
                                Kategori Masukan <span class="text-rose-500">*</span>
                            </label>
                            <select name="category" id="category" required class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                                <option value="Pelayanan Pengangkutan" {{ old('category') == 'Pelayanan Pengangkutan' ? 'selected' : '' }}>Pelayanan Pengangkutan Sampah</option>
                                <option value="Ketepatan Jadwal" {{ old('category') == 'Ketepatan Jadwal' ? 'selected' : '' }}>Ketepatan Waktu & Jadwal</option>
                                <option value="Fasilitas & Tong Sampah" {{ old('category') == 'Fasilitas & Tong Sampah' ? 'selected' : '' }}>Fasilitas / Tempat Sampah Umum</option>
                                <option value="Kinerja Petugas" {{ old('category') == 'Kinerja Petugas' ? 'selected' : '' }}>Kinerja & Sikap Petugas Lapangan</option>
                                <option value="Bank Sampah / Daur Ulang" {{ old('category') == 'Bank Sampah / Daur Ulang' ? 'selected' : '' }}>Bank Sampah & Daur Ulang</option>
                                <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya / Umum</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="subject" class="block text-xs font-bold text-zinc-800 mb-1.5">
                            Subjek / Judul Masukan <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required placeholder="Contoh: Usul penambahan armada di RW 03 pada akhir pekan"
                               class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">
                    </div>

                    <div>
                        <label for="message" class="block text-xs font-bold text-zinc-800 mb-1.5">
                            Isi Kritik atau Saran <span class="text-rose-500">*</span>
                        </label>
                        <textarea name="message" id="message" rows="5" required minlength="10" placeholder="Tuliskan saran dan kritik Anda secara jelas dan membangun..."
                                  class="w-full px-3.5 py-2.5 bg-zinc-50 border border-zinc-300 rounded-xl text-sm text-zinc-900 focus:ring-2 focus:ring-black focus:outline-none transition-all">{{ old('message') }}</textarea>
                        <span class="text-[11px] text-zinc-400 mt-1 block">Minimal 10 karakter. Masukan Anda akan ditinjau langsung oleh Admin Desa.</span>
                    </div>

                    <div class="pt-3 border-t border-zinc-100 flex items-center justify-end">
                        <button type="submit" class="px-6 py-2.5 rounded-xl bg-black hover:bg-zinc-800 text-white font-bold text-xs shadow-md transition-all flex items-center gap-2">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Kirim Kritik & Saran</span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

        <!-- Info Column (1 Col) -->
        <div class="space-y-5">
            <div class="bg-black text-white rounded-2xl p-5 shadow-sm border border-zinc-800">
                <div class="flex items-center gap-2 text-zinc-300 font-bold text-xs uppercase tracking-wider mb-2">
                    <i class="fa-solid fa-bullhorn text-white"></i>
                    <span>Tujuan Kritik & Saran</span>
                </div>
                <p class="text-xs text-zinc-300 leading-relaxed mb-3">
                    Layanan ini dibuat agar warga dapat berpartisipasi aktif dalam memelihara kebersihan lingkungan desa. Semua saran dibaca langsung oleh tim pengelola desa.
                </p>
                <div class="p-3 bg-zinc-900 rounded-xl border border-zinc-800 text-[11px] text-zinc-300">
                    <i class="fa-solid fa-check text-white mr-1.5"></i> Masukan Anda menjadi acuan evaluasi rute armada TPS desa.
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
