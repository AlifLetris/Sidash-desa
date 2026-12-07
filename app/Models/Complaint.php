<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'rw',
        'rt',
        'address_detail',
        'description',
        'photo_evidence',
        'status',
        'assigned_to',
        'assigned_at',
        'started_at',
        'admin_notes',
        'completion_photo',
        'completion_notes',
        'completed_at',
        'rating',
        'feedback_notes',
        'feedback_submitted_at',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'assigned_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
            'feedback_submitted_at' => 'datetime',
            'rating' => 'integer',
        ];
    }

    /**
     * Warga yang membuat laporan/pengaduan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Petugas lapangan yang ditugaskan menangani pengaduan.
     */
    public function officer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Ulasan / feedback yang diberikan warga atas pengaduan ini.
     */
    public function feedback(): HasOne
    {
        return $this->hasOne(Feedback::class, 'complaint_id');
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Menunggu Diproses',
            'processing' => 'Sedang Diproses',
            'completed' => 'Selesai Diangkut',
            default => ucfirst($this->status),
        };
    }

    public function getStatusBadgeClassesAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'bg-amber-50 text-amber-700 border-amber-200 ring-1 ring-amber-600/20',
            'processing' => 'bg-sky-50 text-sky-700 border-sky-200 ring-1 ring-sky-600/20',
            'completed' => 'bg-emerald-50 text-emerald-700 border-emerald-200 ring-1 ring-emerald-600/20',
            default => 'bg-gray-50 text-gray-700 border-gray-200',
        };
    }

    public function getPhotoEvidenceUrlAttribute(): ?string
    {
        if (! $this->photo_evidence) {
            return null;
        }

        return Storage::url($this->photo_evidence);
    }

    public function getCompletionPhotoUrlAttribute(): ?string
    {
        if (! $this->completion_photo) {
            return null;
        }

        return Storage::url($this->completion_photo);
    }
}
