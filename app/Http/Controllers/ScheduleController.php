<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    /**
     * Tampilkan jadwal pengambilan sampah 16 RW untuk Warga (terotentikasi).
     */
    public function index(Request $request): View
    {
        $selectedRw = $request->input('rw');
        $selectedDay = $request->input('day');

        $query = Schedule::query()->orderBy('rw');

        if ($selectedRw) {
            $query->where('rw', str_pad($selectedRw, 2, '0', STR_PAD_LEFT));
        }

        if ($selectedDay) {
            $query->where('days', 'like', "%{$selectedDay}%");
        }

        $schedules = $query->get();

        $allRws = Schedule::select('rw')->orderBy('rw')->pluck('rw')->unique();

        return view('warga.schedules', compact('schedules', 'allRws', 'selectedRw', 'selectedDay'));
    }

    /**
     * Tampilkan jadwal pengambilan sampah 16 RW untuk Publik / Tamu Umum.
     */
    public function publicIndex(Request $request): View
    {
        $selectedRw = $request->input('rw');
        $selectedDay = $request->input('day');

        $query = Schedule::query()->orderBy('rw');

        if ($selectedRw) {
            $query->where('rw', str_pad($selectedRw, 2, '0', STR_PAD_LEFT));
        }

        if ($selectedDay) {
            $query->where('days', 'like', "%{$selectedDay}%");
        }

        $schedules = $query->get();
        $allRws = Schedule::select('rw')->orderBy('rw')->pluck('rw')->unique();

        return view('public.schedules', compact('schedules', 'allRws', 'selectedRw', 'selectedDay'));
    }

    /**
     * Tampilkan jadwal pengambilan sampah di panel Admin.
     */
    public function adminIndex(Request $request): View
    {
        $schedules = Schedule::orderBy('rw')->get();

        return view('admin.schedules.index', compact('schedules'));
    }
}
