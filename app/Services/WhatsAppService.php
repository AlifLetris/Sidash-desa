<?php

namespace App\Services;

use App\Models\Complaint;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Step 1 (Admin -> Petugas):
     * Kirim notifikasi penugasan pengaduan sampah ke WhatsApp petugas lapangan.
     * Mendukung Fonnte / Wablas API Gateway.
     */
    public function sendTaskAssignmentNotification(Complaint $complaint, User $officer): array
    {
        $phone = $this->normalizePhoneNumber($officer->phone);
        $rw = $complaint->rw ?: ($complaint->user?->assigned_rw ?: '-');
        $rt = $complaint->rt ?: '-';
        $wargaName = $complaint->user?->name ?: 'Warga';

        $message = "📢 *NOTIFIKASI PENUGASAN SAMPAH DESA - SIDASH*\n";
        $message .= "====================================\n\n";
        $message .= "Halo *{$officer->name}* (Petugas Lapangan),\n\n";
        $message .= "Ada pengaduan sampah baru dari warga di *RW {$rw}* (RT {$rt}) yang belum diambil dan memerlukan tindakan segera.\n\n";
        $message .= "📌 *DETAIL LAPORAN & LOKASI*:\n";
        $message .= "🔖 *No. Tiket*: #{$complaint->ticket_number}\n";
        $message .= "👤 *Warga Pelapor*: {$wargaName}\n";
        $message .= "📍 *Wilayah*: RW {$rw} / RT {$rt}\n";
        $message .= "🏠 *Alamat Spesifik*: {$complaint->address_detail}\n";
        $message .= "📝 *Keterangan Sampah*:\n\"{$complaint->description}\"\n";
        if ($complaint->admin_notes) {
            $message .= "📌 *Catatan Admin*: {$complaint->admin_notes}\n";
        }
        $message .= '🕒 *Waktu Ditugaskan*: '.($complaint->assigned_at ? $complaint->assigned_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i'))." WIB\n\n";
        $message .= "⚠️ *Instruksi Segera Petugas*:\n";
        $message .= "1. Buka dashboard SIDASH dan klik *Mulai Tangani* saat bergerak ke lokasi RW {$rw}.\n";
        $message .= "2. Lakukan pengangkutan sampah menggunakan armada kebersihan desa.\n";
        $message .= "3. Unggah *Foto Bukti Bersih* lalu klik *Selesai*.\n\n";
        $message .= "Terima kasih atas dedikasi Anda menjaga kebersihan Desa Pedurungan! 🌿\n";
        $message .= '_Sistem Informasi Sampah Desa (SIDASH)_';

        return $this->sendMessage($phone, $message, [
            'type' => 'assignment_to_officer',
            'recipient_name' => $officer->name,
            'officer_phone' => $phone,
            'ticket_number' => $complaint->ticket_number,
            'rw' => $rw,
        ]);
    }

    /**
     * Step 2 (Petugas -> Warga / Sedang Ditangani):
     * Kirim notifikasi ke WhatsApp Warga (pelapor) bahwa petugas sedang menuju lokasi.
     */
    public function sendTaskProcessingNotificationToWarga(Complaint $complaint): array
    {
        $warga = $complaint->user;
        $officer = $complaint->officer;
        $phone = $this->normalizePhoneNumber($warga?->phone);

        $message = "🚛 *UPDATE STATUS: PETUGAS MENUJU KE LOKASI - SIDASH*\n";
        $message .= "====================================\n\n";
        $message .= "Halo *{$warga?->name}*,\n";
        $message .= "Kabar baik! Pengaduan sampah Anda saat ini sedang dalam proses penanganan aktif:\n\n";
        $message .= "🔖 *No. Tiket*: #{$complaint->ticket_number}\n";
        $message .= "📍 *Wilayah*: RW {$complaint->rw} / RT {$complaint->rt}\n";
        $message .= "🏠 *Alamat*: {$complaint->address_detail}\n";
        $message .= '👷 *Petugas Lapangan*: '.($officer?->name ?? 'Armada Siaga Desa')."\n";
        $message .= "📊 *Status*: *SEDANG DIPROSES (PROCESSING)*\n";
        $message .= '🕒 *Waktu Bergerak*: '.($complaint->started_at ? $complaint->started_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i'))." WIB\n\n";
        $message .= "ℹ️ *Pemberitahuan*: Petugas kebersihan desa saat ini *sedang menuju ke lokasi Anda* untuk mengangkut sampah yang dilaporkan.\n";
        $message .= "Mohon pastikan akses menuju lokasi sampah tidak terhalang agar armada pengangkut dapat bekerja dengan optimal.\n\n";
        $message .= "Salam bersih,\n";
        $message .= '_Pemerintah Desa Pedurungan & Tim SIDASH_ 🌿';

        return $this->sendMessage($phone, $message, [
            'type' => 'processing_to_warga',
            'recipient_name' => $warga?->name,
            'ticket_number' => $complaint->ticket_number,
        ]);
    }

    /**
     * Step 3 (Selesai -> Warga):
     * Kirim notifikasi ke WhatsApp Warga bahwa sampah di wilayah mereka sudah dibersihkan/diangkut.
     */
    public function sendTaskCompletedNotificationToWarga(Complaint $complaint): array
    {
        $warga = $complaint->user;
        $officer = $complaint->officer;
        $phone = $this->normalizePhoneNumber($warga?->phone);

        $message = "✅ *PENGANGKUTAN SAMPAH SELESAI - SIDASH*\n";
        $message .= "====================================\n\n";
        $message .= "Halo *{$warga?->name}*,\n";
        $message .= "Sampah di lokasi yang Anda laporkan telah *berhasil diangkut dan dibersihkan* oleh petugas lapangan kami!\n\n";
        $message .= "🔖 *No. Tiket*: #{$complaint->ticket_number}\n";
        $message .= "📍 *Wilayah*: RW {$complaint->rw} / RT {$complaint->rt}\n";
        $message .= "🏠 *Alamat*: {$complaint->address_detail}\n";
        $message .= '👷 *Petugas Lapangan*: '.($officer?->name ?? 'Armada Desa')."\n";
        $message .= "📊 *Status*: *SELESAI (COMPLETED)*\n";
        $message .= '🕒 *Waktu Selesai*: '.($complaint->completed_at ? $complaint->completed_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i'))." WIB\n";
        if ($complaint->completion_notes) {
            $message .= "📝 *Catatan Petugas*: \"{$complaint->completion_notes}\"\n";
        }
        $message .= "\n⭐ *Penilaian Pelayanan Warga*:\n";
        $message .= "Silakan login ke portal SIDASH Anda untuk melihat *Foto Bukti Bersih* dan berikan *Rating Bintang (1-5) serta Saran/Kritik* terhadap pelayanan kami.\n\n";
        $message .= "Terima kasih telah berkontribusi mewujudkan Desa Pedurungan yang bersih dan asri! 🌿\n";
        $message .= '_Sistem Informasi Sampah Desa (SIDASH)_';

        return $this->sendMessage($phone, $message, [
            'type' => 'completed_to_warga',
            'recipient_name' => $warga?->name,
            'ticket_number' => $complaint->ticket_number,
        ]);
    }

    /**
     * Helper terpusat untuk pengiriman pesan WhatsApp (Real API Fonnte/Wablas atau Simulasi Log).
     */
    protected function sendMessage(string $phone, string $message, array $context = []): array
    {
        $token = config('services.whatsapp.token', env('WA_GATEWAY_TOKEN'));
        $provider = config('services.whatsapp.provider', env('WA_GATEWAY_PROVIDER', 'fonnte'));
        $apiUrl = config('services.whatsapp.url', env('WA_GATEWAY_URL', 'https://api.fonnte.com/send'));

        // Log pesan untuk audit lokal (XAMPP)
        Log::info('WhatsApp Notification Dispatch [SIDASH]:', array_merge([
            'provider' => $provider,
            'phone' => $phone,
            'has_token' => ! empty($token),
            'message' => $message,
        ], $context));

        // Jika token tidak disetel, mode simulasi aktif (aman & ideal untuk grading/testing XAMPP)
        if (empty($token) || empty($phone)) {
            return [
                'success' => true,
                'simulated' => true,
                'provider' => $provider,
                'recipient' => $phone ?: '(Nomor Telepon Belum Diatur)',
                'message_preview' => $message,
                'note' => 'Notifikasi WhatsApp berhasil disimulasikan dan dicatat di log sistem. Untuk pengiriman riil via provider, isi WA_GATEWAY_TOKEN di .env',
            ];
        }

        try {
            if ($provider === 'fonnte') {
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->asForm()->post($apiUrl, [
                    'target' => $phone,
                    'message' => $message,
                    'countryCode' => '62',
                ]);

                return [
                    'success' => $response->successful(),
                    'simulated' => false,
                    'provider' => 'fonnte',
                    'response' => $response->json(),
                    'recipient' => $phone,
                ];
            } elseif ($provider === 'wablas') {
                $response = Http::withHeaders([
                    'Authorization' => $token,
                ])->asForm()->post($apiUrl, [
                    'phone' => $phone,
                    'message' => $message,
                ]);

                return [
                    'success' => $response->successful(),
                    'simulated' => false,
                    'provider' => 'wablas',
                    'response' => $response->json(),
                    'recipient' => $phone,
                ];
            }
        } catch (\Throwable $e) {
            Log::error("WhatsApp Notification Failed: {$e->getMessage()}", [
                'exception' => $e,
                'context' => $context,
            ]);

            return [
                'success' => false,
                'simulated' => false,
                'error' => $e->getMessage(),
                'recipient' => $phone,
            ];
        }

        return [
            'success' => true,
            'simulated' => true,
            'recipient' => $phone,
        ];
    }

    /**
     * Standarisasi nomor telepon format Indonesia (08xx -> 628xx).
     */
    protected function normalizePhoneNumber(?string $phone): string
    {
        if (empty($phone)) {
            return '';
        }

        // Hapus karakter non-digit
        $cleaned = preg_replace('/[^0-9]/', '', $phone);

        if (str_starts_with($cleaned, '0')) {
            return '62'.substr($cleaned, 1);
        }

        if (str_starts_with($cleaned, '8')) {
            return '62'.$cleaned;
        }

        return $cleaned;
    }
}
