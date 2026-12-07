<?php

namespace App\Http\Controllers;

use App\Models\Feedback;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FeedbackController extends Controller
{
    /**
     * Tampilkan formulir Kritik dan Saran bagi Warga.
     */
    public function create(): View
    {
        $user = Auth::user();

        return view('warga.feedback.create', compact('user'));
    }

    /**
     * Simpan kritik dan saran yang dikirimkan warga.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:20'],
            'subject' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:100'],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'subject.required' => 'Judul kritik atau saran wajib diisi.',
            'category.required' => 'Kategori wajib dipilih.',
            'message.required' => 'Pesan kritik dan saran wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
            'rating.required' => 'Silakan berikan penilaian bintang pelayanan.',
        ]);

        Feedback::create([
            'user_id' => Auth::id(),
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'category' => $validated['category'],
            'message' => $validated['message'],
            'rating' => $validated['rating'],
        ]);

        return back()->with('success', 'Terima kasih! Kritik dan saran Anda berhasil dikirim untuk meningkatkan mutu pelayanan kebersihan desa.');
    }

    /**
     * Tampilkan daftar kritik dan saran masuk di panel Admin.
     */
    public function adminIndex(Request $request): View
    {
        $category = $request->input('category');
        $rating = $request->input('rating');

        $query = Feedback::with(['complaint', 'user'])->latest();

        if ($category) {
            $query->where('category', $category);
        }

        if ($rating) {
            $query->where('rating', $rating);
        }

        $feedbacks = $query->paginate(15)->withQueryString();

        $stats = [
            'total' => Feedback::count(),
            'avg_rating' => round(Feedback::avg('rating') ?? 0, 1),
            'five_star' => Feedback::where('rating', 5)->count(),
        ];

        return view('admin.feedbacks.index', compact('feedbacks', 'stats', 'category', 'rating'));
    }
}
