<!DOCTYPE html>
<html lang="id" class="h-full bg-zinc-950">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - SIDASH Desa Pedurungan</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js (Reactive UI) -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-full flex items-center justify-center p-4 bg-zinc-950 text-zinc-100 antialiased relative">

    <!-- Subtle Background Overlay -->
    <div class="fixed inset-0 z-0 bg-cover bg-center bg-no-repeat opacity-25" style="background-image: url('{{ asset('image/background.jpg') }}');"></div>
    <div class="fixed inset-0 z-0 bg-black/80 backdrop-blur-sm"></div>

    <div class="w-full max-w-md relative z-10 my-8">
        
        <!-- Logo & Header -->
        <div class="text-center mb-6">
            <a href="{{ route('landing') }}" class="inline-flex items-center justify-center gap-3 group">
                <img src="{{ asset('image/logo pedurungan.jpg') }}" alt="Logo Pedurungan" class="w-14 h-14 rounded-xl object-cover border border-zinc-700 shadow-xl group-hover:scale-105 transition-transform">
                <div class="text-left">
                    <h1 class="text-2xl font-black text-white tracking-tight">SIDASH</h1>
                    <p class="text-xs text-zinc-400 font-semibold">Desa Pedurungan</p>
                </div>
            </a>
            <p class="text-xs text-zinc-400 mt-2">Sistem Informasi Pengelolaan Sampah Desa Terpadu</p>
        </div>

        <!-- Login Card Minimalist Black & White -->
        <div class="bg-black/90 border border-zinc-800 rounded-2xl p-6 sm:p-8 shadow-2xl backdrop-blur-md">
            
            <h2 class="text-lg font-black text-white mb-1">Masuk ke Portal</h2>
            <p class="text-xs text-zinc-400 mb-6">Masukkan alamat email dan kata sandi akun Anda.</p>

            @if(session('info'))
                <div class="mb-4 p-3 rounded-xl bg-zinc-900 border border-zinc-700 text-xs text-zinc-300">
                    {{ session('info') }}
                </div>
            @endif

            @if(session('warning'))
                <div class="mb-4 p-3 rounded-xl bg-zinc-900 border border-zinc-700 text-xs text-zinc-300">
                    {{ session('warning') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-zinc-900 border border-rose-500/50 text-xs text-rose-300">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-zinc-300 mb-1.5">Alamat Email</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500">
                            <i class="fa-regular fa-envelope text-sm"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                               class="w-full pl-10 pr-4 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                               placeholder="nama@email.com">
                    </div>
                </div>

                <div x-data="{ showPassword: false }">
                    <label for="password" class="block text-xs font-bold text-zinc-300 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-zinc-500">
                            <i class="fa-solid fa-lock text-sm"></i>
                        </div>
                        <input :type="showPassword ? 'text' : 'password'" 
                               type="password"
                               id="password" 
                               name="password" 
                               required
                               class="w-full pl-10 pr-11 py-2.5 bg-zinc-900 border border-zinc-800 rounded-xl text-sm text-white placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-white focus:border-transparent transition-all"
                               placeholder="••••••••">
                        <button type="button" 
                                @click="showPassword = !showPassword"
                                onclick="togglePasswordVisibility()"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-zinc-400 hover:text-white transition-colors focus:outline-none cursor-pointer"
                                :title="showPassword ? 'Sembunyikan Kata Sandi' : 'Tampilkan Kata Sandi'"
                                aria-label="Toggle password visibility">
                            <i id="passwordToggleIcon" 
                               class="fa-regular fa-eye text-sm transition-transform"
                               :class="showPassword ? 'fa-regular fa-eye-slash text-zinc-200' : 'fa-regular fa-eye text-zinc-400'"></i>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer text-zinc-400">
                        <input type="checkbox" name="remember" class="rounded bg-zinc-900 border-zinc-700 text-white focus:ring-white">
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-white hover:bg-zinc-200 text-black font-black text-sm shadow-lg transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                    Masuk Sekarang
                </button>
            </form>

            <div class="mt-6 text-center text-xs text-zinc-400 pt-4 border-t border-zinc-800/80">
                Belum punya akun warga? 
                <a href="{{ route('register') }}" class="font-bold text-white hover:underline ml-1">Daftar Akun Baru</a>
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

    <!-- Script Fallback Vanilla JS untuk Toggle Password -->
    <script>
        function togglePasswordVisibility() {
            if (window.Alpine) return;
            const input = document.getElementById('password');
            const icon = document.getElementById('passwordToggleIcon');
            if (!input) return;

            if (input.type === 'password') {
                input.type = 'text';
                if (icon) {
                    icon.className = 'fa-regular fa-eye-slash text-zinc-200 text-sm';
                }
            } else {
                input.type = 'password';
                if (icon) {
                    icon.className = 'fa-regular fa-eye text-zinc-400 text-sm';
                }
            }
        }
    </script>

</body>
</html>
