<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Halaman landing awal atau alur redirect.
     */
    public function landing(): RedirectResponse|View
    {
        if (Auth::check()) {
            return $this->index();
        }

        // Hitung statistik untuk informasi di landing page
        $totalSchedules = Schedule::count();
        $totalCleaned = Complaint::where('status', 'completed')->count();
        $totalOfficers = User::where('role', 'petugas')->count();
        $schedules = Schedule::orderBy('rw')->get();
        $allRws = Schedule::select('rw')->orderBy('rw')->pluck('rw')->unique();

        return view('welcome', compact('totalSchedules', 'totalCleaned', 'totalOfficers', 'schedules', 'allRws'));
    }

    /**
     * Redirect dashboard utama sesuai hak akses role pengguna yang sedang login.
     */
    public function index(): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'petugas' => redirect()->route('petugas.dashboard'),
            default => redirect()->route('warga.schedules.index'),
        };
    }
}
