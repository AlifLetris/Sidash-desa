<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Warga - SIDASH Desa Pedurungan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="min-h-full flex items-center justify-center p-4 bg-zinc-950 text-zinc-100 antialiased relative">

    <!-- Subtle Background Overlay -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat opacity-25" style="background-image: url('{{ asset('image/background.jpg') }}');"></div>
    <div class="fixed inset-0 z-0 bg-black/80 backdrop-blur-sm"></div>

    <div class="w-full max-w-lg relative z-10 my-8">
        
        <!-- Logo & Header -->
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center justify-center gap-3 group">
                <img src="{{ asset('image/logo pedurungan.jpg') }}" alt="Logo Pedurungan" class="w-14 h-14 rounded-xl object-cover border border-zinc-700 shadow-xl group-hover:scale-105 transition-transform">
                <div class="text-left">
                    <h1 class="text-2xl font-black text-white tracking-tight">SIDASH</h1>
                    <p class="text-xs text-zinc-400 font-semibold">Desa Pedurungan</p>
                </div>
            </a>
            <p class="text-xs text-zinc-400 mt-2">Pendaftaran Akun Khusus Masyarakat / Warga Desa</p>
        </div>

        <!-- Register Card Minimalist Black & White -->
        <div class="bg-black/90 border border-zinc-800 rounded-2xl p-6 sm:p-8 shadow-2xl backdrop-blur-md">
            
            <h2 class="text-lg font-black text-white mb-1">Daftar Akun Warga</h2>
            <p class="text-xs text-zinc-400 mb-4">Pendaftaran mandiri ini khusus bagi warga desa untuk melihat jadwal dan membuat pengaduan sampah.</p>

            <div class="mb-5 p-3 rounded-xl bg-zinc-900 border border-zinc-700 text-[11px] text-zinc-300 flex items-start gap-2">
                <i class="fa-solid fa-circle-info text-white mt-0.5"></i>
                <span><strong>Catatan:</strong> Akun Petugas Lapangan tidak dapat mendaftar mandiri dan didaftarkan langsung oleh Admin Desa.</span>
            </div>

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-zinc-900 border border-rose-500/50 text-xs text-rose-300">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-bold text-zinc-300 mb-1.5">Nama Lengkap Sesuai KTP <span class="text-rose-400">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                           class="w-full px-4 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                           placeholder="Contoh: Budi Gunawan">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="email" class="block text-xs font-bold text-zinc-300 mb-1.5">Alamat Email <span class="text-rose-400">*</span></label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                               class="w-full px-4 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                               placeholder="nama@email.com">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-zinc-300 mb-1.5">No. WhatsApp / HP <span class="text-rose-400">*</span></label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                               class="w-full px-4 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                               placeholder="081234567890">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-zinc-300 mb-1.5">Kata Sandi <span class="text-rose-400">*</span></label>
                        <input type="password" id="password" name="password" required
                               class="w-full px-4 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                               placeholder="Minimal 6 karakter">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-zinc-300 mb-1.5">Ulangi Kata Sandi <span class="text-rose-400">*</span></label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required
                               class="w-full px-4 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                               placeholder="Ulangi kata sandi">
                    </div>
                </div>

                <button type="submit" class="w-full mt-2 py-3 px-4 rounded-xl bg-white hover:bg-zinc-200 text-black font-black text-sm shadow-lg transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                    Daftar Sebagai Warga
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-zinc-400 pt-4 border-t border-zinc-800">
                Sudah memiliki akun terdaftar? 
                <a href="{{ route('login') }}" class="font-bold text-white hover:underline ml-1">Masuk di sini</a>
            </div>

            <div class="mt-3 text-center">
                <a href="{{ route('landing') }}" class="text-xs text-zinc-500 hover:text-zinc-300 transition-colors">
                    <i class="fa-solid fa-arrow-left mr-1"></i> Kembali ke Beranda
                </a>
            </div>

        </div>

        <p class="text-center text-zinc-500 text-xs mt-6">
            &copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.
        </p>

    </div>

</body>
</html>
