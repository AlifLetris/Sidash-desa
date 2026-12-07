<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class OfficerController extends Controller
{
    /**
     * Tampilkan daftar seluruh Petugas Lapangan yang terdaftar oleh Admin Desa.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $query = User::where('role', 'petugas')
            ->withCount([
                'assignedTasks',
                'assignedTasks as active_tasks_count' => function ($q) {
                    $q->where('status', 'processing');
                },
                'assignedTasks as completed_tasks_count' => function ($q) {
                    $q->where('status', 'completed');
                },
            ])
            ->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('assigned_rw', 'like', "%{$search}%")
                    ->orWhere('schedule_days', 'like', "%{$search}%");
            });
        }

        $officers = $query->paginate(10)->withQueryString();

        $stats = [
            'total_officers' => User::where('role', 'petugas')->count(),
            'total_active_tasks' => User::where('role', 'petugas')->withCount(['assignedTasks as processing_count' => function ($q) {
                $q->where('status', 'processing');
            }])->get()->sum('processing_count'),
        ];

        return view('admin.officers.index', compact('officers', 'stats', 'search'));
    }

    /**
     * Tampilkan form pembuatan akun Petugas Lapangan baru.
     */
    public function create(): View
    {
        return view('admin.officers.create');
    }

    /**
     * Daftarkan akun Petugas Lapangan baru oleh Admin Desa.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'assigned_rw' => ['required', 'string', 'max:100'],
            'schedule_days' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'name.required' => 'Nama lengkap petugas lapangan wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.unique' => 'Email ini sudah digunakan oleh akun lain.',
            'phone.required' => 'Nomor WhatsApp / HP petugas wajib diisi untuk notifikasi.',
            'assigned_rw.required' => 'Wilayah RW binaan/tugas wajib dipilih/diisi.',
            'password.required' => 'Kata sandi akun petugas wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        $officer = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'role' => 'petugas', // Otomatis diset sebagai petugas
            'assigned_rw' => $validated['assigned_rw'],
            'schedule_days' => $validated['schedule_days'] ?? null,
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()->route('admin.officers.index')
            ->with('success', "Akun Petugas Lapangan '{$officer->name}' berhasil didaftarkan! Petugas kini dapat login untuk menerima tugas penjemputan.");
    }

    /**
     * Hapus akun Petugas Lapangan jika sudah tidak aktif.
     */
    public function destroy(User $user): RedirectResponse
    {
        if ($user->role !== 'petugas') {
            abort(403, 'Aksi tidak diizinkan.');
        }

        // Cek jika petugas masih memiliki tugas yang berstatus 'processing'
        $activeTasks = $user->assignedTasks()->where('status', 'processing')->count();
        if ($activeTasks > 0) {
            return back()->with('error', "Gagal menghapus! Petugas '{$user->name}' masih memiliki {$activeTasks} tugas penjemputan sampah yang sedang diproses. Alihkan tugas terlebih dahulu.");
        }

        $name = $user->name;
        $user->delete();

        return redirect()->route('admin.officers.index')
            ->with('success', "Akun Petugas Lapangan '{$name}' berhasil dihapus.");
    }
}
