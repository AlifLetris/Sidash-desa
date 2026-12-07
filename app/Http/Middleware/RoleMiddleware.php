<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('warning', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if (! in_array($user->role, $roles, true)) {
            // Pengalihan otomatis sesuai role pengguna jika mencoba mengakses halaman yang bukan haknya
            $targetRoute = match ($user->role) {
                'admin' => 'admin.dashboard',
                'petugas' => 'petugas.dashboard',
                default => 'warga.schedules.index',
            };

            return redirect()->route($targetRoute)->with('error', 'Akses ditolak: Anda tidak memiliki izin untuk membuka halaman tersebut.');
        }

        return $next($request);
    }
}
