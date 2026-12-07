<?php

namespace App\Http\Controllers;

use App\Mail\ComplaintAssignedMail;
use App\Mail\ComplaintCompletedMail;
use App\Mail\ComplaintProcessingMail;
use App\Models\Complaint;
use App\Models\Feedback;
use App\Models\User;
use App\Services\WhatsAppService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ComplaintController extends Controller
{
    public function __construct(
        protected WhatsAppService $whatsAppService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | FITUR ROLE: WARGA
    |--------------------------------------------------------------------------
    */

    /**
     * Tampilkan formulir Lapor Sampah bagi Warga (RW 01 s.d RW 16).
     */
    public function create(): View
    {
        // Siapkan opsi RW 01 s.d RW 16 sesuai spesifikasi
        $rwList = [];
        for ($i = 1; $i <= 16; $i++) {
            $rwList[] = str_pad($i, 2, '0', STR_PAD_LEFT);
        }

        return view('warga.complaints.create', compact('rwList'));
    }

    /**
     * Simpan pengaduan sampah baru yang diajukan oleh Warga.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'rw' => ['required', 'string', 'in:'.implode(',', array_map(fn ($i) => str_pad($i, 2, '0', STR_PAD_LEFT), range(1, 16)))],
            'rt' => ['required', 'string', 'max:10'],
            'address_detail' => ['required', 'string', 'max:500'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'photo_evidence' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Max 5MB
        ], [
            'rw.required' => 'Pilih nomor RW lokasi penumpukan sampah.',
            'rt.required' => 'Nomor RT wajib diisi.',
            'address_detail.required' => 'Detail alamat / patokan lokasi wajib diisi.',
            'description.required' => 'Keterangan pengaduan wajib diisi.',
            'description.min' => 'Keterangan minimal 10 karakter agar petugas memahami kondisi sampah.',
            'photo_evidence.required' => 'Foto bukti sampah belum diambil wajib diunggah.',
            'photo_evidence.image' => 'File harus berupa gambar.',
            'photo_evidence.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, WEBP.',
            'photo_evidence.max' => 'Ukuran foto maksimal 5MB.',
        ]);

        // Upload foto bukti ke storage/app/public/complaints
        $photoPath = $request->file('photo_evidence')->store('complaints', 'public');

        // Gunakan waktu saat ini (WIB / Asia/Jakarta)
        $currentTimestamp = Carbon::now();

        // Buat nomor tiket unik (contoh: LAP-20261114-A7K9X)
        $todayStr = $currentTimestamp->format('Ymd');
        $randomCode = strtoupper(Str::random(5));
        $ticketNumber = "LAP-{$todayStr}-{$randomCode}";

        $complaint = Complaint::create([
            'ticket_number' => $ticketNumber,
            'user_id' => Auth::id(),
            'rw' => $validated['rw'],
            'rt' => $validated['rt'],
            'address_detail' => $validated['address_detail'],
            'description' => $validated['description'],
            'photo_evidence' => $photoPath,
            'status' => 'pending',
            'created_at' => $currentTimestamp,
            'updated_at' => $currentTimestamp,
        ]);

        return redirect()->route('warga.complaints.history')
            ->with('success', 'Berhasil! Laporan pengaduan sampah Anda berhasil dikirim dan tercatat di sistem warga. Menunggu verifikasi dari admin desa.');
    }

    /**
     * Tampilkan riwayat pengaduan milik Warga yang sedang login.
     */
    public function myHistory(Request $request): View
    {
        $status = $request->input('status');

        $query = Complaint::where('user_id', Auth::id())
            ->with(['officer', 'feedback'])
            ->latest();

        if ($status && in_array($status, ['pending', 'processing', 'completed'], true)) {
            $query->where('status', $status);
        }

        $complaints = $query->paginate(10)->withQueryString();

        $stats = [
            'total' => Complaint::where('user_id', Auth::id())->count(),
            'pending' => Complaint::where('user_id', Auth::id())->where('status', 'pending')->count(),
            'processing' => Complaint::where('user_id', Auth::id())->where('status', 'processing')->count(),
            'completed' => Complaint::where('user_id', Auth::id())->where('status', 'completed')->count(),
        ];

        return view('warga.complaints.history', compact('complaints', 'stats', 'status'));
    }

    /**
     * Detail pengaduan untuk Warga.
     */
    public function show(Complaint $complaint): View
    {
        // Pastikan warga hanya bisa melihat laporannya sendiri
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk melihat laporan ini.');
        }

        $complaint->load(['officer', 'user', 'feedback']);

        return view('warga.complaints.show', compact('complaint'));
    }

    /**
     * Kirim ulasan, kritik/saran, dan rating bintang (1-5) dari warga
     * khusus untuk pengaduan yang statusnya sudah 'completed'.
     */
    public function submitFeedback(Request $request, Complaint $complaint): RedirectResponse
    {
        if ($complaint->user_id !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk memberikan ulasan pada laporan ini.');
        }

        if ($complaint->status !== 'completed') {
            return back()->with('warning', 'Ulasan dan penilaian hanya dapat diberikan setelah penanganan sampah berstatus selesai.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'feedback_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rating.required' => 'Pilih penilaian bintang (1 sampai 5 bintang).',
            'rating.min' => 'Penilaian minimal 1 bintang.',
            'rating.max' => 'Penilaian maksimal 5 bintang.',
            'feedback_notes.required' => 'Saran dan kritik terhadap pelayanan wajib diisi.',
            'feedback_notes.min' => 'Ulasan minimal 5 karakter.',
            'feedback_notes.max' => 'Ulasan maksimal 1000 karakter.',
        ]);

        // Simpan ke record pengaduan
        $complaint->update([
            'rating' => $validated['rating'],
            'feedback_notes' => $validated['feedback_notes'],
            'feedback_submitted_at' => now(),
        ]);

        // Rekam atau perbarui ke tabel feedback utama desa agar terpantau di panel Admin
        /** @var User $warga */
        $warga = Auth::user();

        Feedback::updateOrCreate(
            ['complaint_id' => $complaint->id],
            [
                'user_id' => $warga->id,
                'name' => $warga->name,
                'email' => $warga->email,
                'phone' => $warga->phone,
                'subject' => "Ulasan Penanganan Sampah Tiket #{$complaint->ticket_number} (RW {$complaint->rw})",
                'category' => 'Ulasan Pengaduan',
                'message' => $validated['feedback_notes'],
                'rating' => $validated['rating'],
            ]
        );

        return back()->with('success', "Terima kasih! Ulasan dan rating bintang {$validated['rating']} Anda telah berhasil tersimpan dan diterima oleh Admin Desa.");
    }

    /*
    |--------------------------------------------------------------------------
    | FITUR ROLE: ADMIN PENGELOLA DESA
    |--------------------------------------------------------------------------
    */

    /**
     * Dashboard Admin: Melihat semua daftar pengaduan dari seluruh RW (RW 01 - 16)
     * beserta aksi penugasan petugas lapangan.
     */
    public function adminIndex(Request $request): View
    {
        $statusFilter = $request->input('status');
        $rwFilter = $request->input('rw');
        $search = $request->input('search');

        $query = Complaint::with(['user', 'officer', 'feedback'])->latest();

        if ($statusFilter && in_array($statusFilter, ['pending', 'processing', 'completed'], true)) {
            $query->where('status', $statusFilter);
        }

        if ($rwFilter) {
            $query->where('rw', str_pad($rwFilter, 2, '0', STR_PAD_LEFT));
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('address_detail', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $complaints = $query->paginate(15)->withQueryString();

        // Data Petugas Lapangan untuk form penugasan di modal Admin
        $officers = User::where('role', 'petugas')->orderBy('name')->get();

        // Statistik ringkas admin
        $stats = [
            'total' => Complaint::count(),
            'pending' => Complaint::where('status', 'pending')->count(),
            'processing' => Complaint::where('status', 'processing')->count(),
            'completed' => Complaint::where('status', 'completed')->count(),
        ];

        return view('admin.dashboard', compact('complaints', 'officers', 'stats', 'statusFilter', 'rwFilter', 'search'));
    }

    /**
     * Detail pengaduan untuk Admin.
     */
    public function adminShow(Complaint $complaint): View
    {
        $complaint->load(['user', 'officer', 'feedback']);
        $officers = User::where('role', 'petugas')->orderBy('name')->get();

        return view('admin.complaints.show', compact('complaint', 'officers'));
    }

    /**
     * Step 1 (Admin -> Petugas):
     * Tombol "Proses" oleh Admin:
     * 1. Menugaskan Petugas Lapangan tertentu.
     * 2. Mengubah status pengaduan menjadi 'processing'.
     * 3. Memicu pengiriman notifikasi WhatsApp API (Fonnte/Wablas) & Email ke Petugas.
     */
    public function assignOfficer(Request $request, Complaint $complaint): RedirectResponse
    {
        $validated = $request->validate([
            'officer_id' => ['required', 'exists:users,id'],
            'admin_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'officer_id.required' => 'Pilih petugas lapangan yang akan ditugaskan.',
            'officer_id.exists' => 'Petugas yang dipilih tidak ditemukan.',
        ]);

        $officer = User::where('id', $validated['officer_id'])
            ->where('role', 'petugas')
            ->firstOrFail();

        // Update data pengaduan menjadi processing
        $complaint->update([
            'status' => 'processing',
            'assigned_to' => $officer->id,
            'assigned_at' => now(),
            'admin_notes' => $validated['admin_notes'] ?? null,
        ]);

        // Eager load data relasi warga pelapor dan petugas untuk kelengkapan wilayah RW & profil
        $complaint->load(['user', 'officer']);

        // 1. Trigger Notifikasi WhatsApp API ke Petugas Lapangan
        $waResult = $this->whatsAppService->sendTaskAssignmentNotification($complaint, $officer);

        // 2. Trigger Pengiriman Email Penugasan ke Petugas Lapangan
        $emailSent = false;
        try {
            if (! empty($officer->email)) {
                Mail::to($officer->email)->send(new ComplaintAssignedMail($complaint, $officer));
                $emailSent = true;
            }
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim email penugasan ke {$officer->email}: ".$e->getMessage());
        }

        $rwText = $complaint->rw ? "RW {$complaint->rw}" : 'lokasi warga';
        $feedbackMsg = "Pengaduan #{$complaint->ticket_number} ({$rwText}) berhasil diproses! Ditugaskan kepada {$officer->name}.";

        if (! empty($waResult['simulated'])) {
            $feedbackMsg .= ' [WhatsApp: Pesan disimulasikan & dicatat di Log]';
        } else {
            $feedbackMsg .= " [WhatsApp: Terkirim via {$waResult['provider']}]";
        }

        if ($emailSent) {
            $feedbackMsg .= " & [Email Penugasan Terkirim ke {$officer->email}]";
        }

        return back()->with('success', $feedbackMsg);
    }

    /*
    |--------------------------------------------------------------------------
    | FITUR ROLE: PETUGAS LAPANGAN / TUKANG SAMPAH
    |--------------------------------------------------------------------------
    */

    /**
     * Dashboard Petugas Lapangan:
     * Melihat daftar tugas wilayah RW mereka yang sedang berstatus 'processing'
     * dan riwayat tugas yang telah selesai.
     */
    public function officerIndex(Request $request): View
    {
        /** @var User $officer */
        $officer = Auth::user();
        $tab = $request->input('tab', 'active'); // 'active' (processing) atau 'completed'

        $query = Complaint::with(['user', 'feedback'])->latest();

        // Tampilkan tugas yang ditugaskan khusus untuk petugas ini
        $query->where('assigned_to', $officer->id);

        if ($tab === 'completed') {
            $query->where('status', 'completed');
        } else {
            // Default: tugas yang perlu dikerjakan (processing)
            $query->where('status', 'processing');
        }

        $tasks = $query->paginate(12)->withQueryString();

        $stats = [
            'active_tasks' => Complaint::where('assigned_to', $officer->id)->where('status', 'processing')->count(),
            'completed_tasks' => Complaint::where('assigned_to', $officer->id)->where('status', 'completed')->count(),
            'all_tasks' => Complaint::where('assigned_to', $officer->id)->count(),
        ];

        return view('petugas.dashboard', compact('tasks', 'stats', 'tab', 'officer'));
    }

    /**
     * Detail tugas untuk Petugas Lapangan.
     */
    public function officerShow(Complaint $complaint): View
    {
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403, 'Tugas ini bukan bagian dari penugasan akun Anda.');
        }

        $complaint->load(['user', 'feedback']);

        return view('petugas.tasks.show', compact('complaint'));
    }

    /**
     * Step 2 (Petugas -> Warga / Sedang Ditangani):
     * Ketika Petugas Lapangan mengklik tombol mulai menangani/proses laporan,
     * status aduan dipastikan "Processing", waktu started_at tercatat, dan
     * sistem otomatis mengirimkan notifikasi (WhatsApp & Email) ke Warga (pelapor)
     * bahwa petugas sedang menuju ke lokasi.
     */
    public function startTask(Request $request, Complaint $complaint): RedirectResponse
    {
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk memproses tugas ini.');
        }

        $complaint->update([
            'status' => 'processing',
            'started_at' => now(),
        ]);

        $complaint->load(['user', 'officer']);

        // 1. Notifikasi WhatsApp ke Warga Pelapor
        $waResult = $this->whatsAppService->sendTaskProcessingNotificationToWarga($complaint);

        // 2. Notifikasi Email ke Warga Pelapor
        $emailSent = false;
        try {
            if (! empty($complaint->user?->email)) {
                Mail::to($complaint->user->email)->send(new ComplaintProcessingMail($complaint));
                $emailSent = true;
            }
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim email update processing ke {$complaint->user?->email}: ".$e->getMessage());
        }

        $msg = "Status pengaduan #{$complaint->ticket_number} berhasil diperbarui menjadi 'Sedang Ditangani'!";

        if (! empty($waResult['simulated'])) {
            $msg .= ' [WhatsApp ke Warga: Disimulasikan di Log]';
        } else {
            $msg .= " [WhatsApp ke Warga: Terkirim via {$waResult['provider']}]";
        }

        if ($emailSent) {
            $msg .= " & [Email ke Warga Terkirim ke {$complaint->user?->email}]";
        }

        return back()->with('success', $msg);
    }

    /**
     * Step 3 (Selesai -> Warga):
     * Tombol "Selesai" oleh Petugas Lapangan:
     * 1. Mengunggah foto bukti baru bahwa sampah sudah diambil/dibersihkan.
     * 2. Mengubah status pengaduan menjadi 'completed'.
     * 3. Mengirimkan notifikasi (WhatsApp & Email) ke Warga bahwa sampah sudah dibersihkan.
     */
    public function completeTask(Request $request, Complaint $complaint): RedirectResponse
    {
        // Pastikan hanya petugas yang ditugaskan yang dapat menyelesaikan
        if ($complaint->assigned_to !== Auth::id()) {
            abort(403, 'Anda tidak memiliki hak akses untuk menyelesaikan tugas ini.');
        }

        $validated = $request->validate([
            'completion_photo' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'completion_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'completion_photo.required' => 'Foto bukti sampah telah dibersihkan/diangkut wajib diunggah.',
            'completion_photo.image' => 'File harus berupa foto/gambar.',
            'completion_photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'completion_photo.max' => 'Ukuran foto maksimal 5MB.',
            'completion_notes.required' => 'Catatan penyelesaian tugas wajib diisi.',
            'completion_notes.min' => 'Catatan minimal 5 karakter.',
        ]);

        // Upload foto bukti penyelesaian ke storage/app/public/completions
        $completionPhotoPath = $request->file('completion_photo')->store('completions', 'public');

        $complaint->update([
            'status' => 'completed',
            'completion_photo' => $completionPhotoPath,
            'completion_notes' => $validated['completion_notes'],
            'completed_at' => now(),
        ]);

        $complaint->load(['user', 'officer']);

        // 1. Notifikasi WhatsApp ke Warga Pelapor
        $waResult = $this->whatsAppService->sendTaskCompletedNotificationToWarga($complaint);

        // 2. Notifikasi Email ke Warga Pelapor
        $emailSent = false;
        try {
            if (! empty($complaint->user?->email)) {
                Mail::to($complaint->user->email)->send(new ComplaintCompletedMail($complaint));
                $emailSent = true;
            }
        } catch (\Throwable $e) {
            Log::error("Gagal mengirim email completion ke {$complaint->user?->email}: ".$e->getMessage());
        }

        $msg = "Tugas penanganan sampah #{$complaint->ticket_number} berhasil diselesaikan! Foto bukti telah tersimpan.";

        if (! empty($waResult['simulated'])) {
            $msg .= ' [WhatsApp ke Warga: Disimulasikan di Log]';
        } else {
            $msg .= " [WhatsApp ke Warga: Terkirim via {$waResult['provider']}]";
        }

        if ($emailSent) {
            $msg .= " & [Email Penyelesaian Terkirim ke {$complaint->user?->email}]";
        }

        return redirect()->route('petugas.dashboard', ['tab' => 'completed'])
            ->with('success', $msg);
    }
}
