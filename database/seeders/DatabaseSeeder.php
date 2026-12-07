<?php

namespace Database\Seeders;

use App\Models\Complaint;
use App\Models\Feedback;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Admin Desa Utama (Wahyu Hidayat - wahyuroih@gmail.com)
        $admin = User::updateOrCreate(
            ['email' => 'wahyuroih@gmail.com'],
            [
                'name' => 'Wahyu Hidayat',
                'phone' => '081234567890',
                'role' => 'admin',
                'password' => Hash::make('password'),
            ]
        );

        // Bersihkan akun petugas lama yang tidak lagi digunakan
        User::where('email', 'petugas@sidash.com')->where('role', 'petugas')->delete();

        // 2. Akun Petugas Lapangan Resmi (3 Petugas sesuai Jadwal Hari Pengambilan)
        // Petugas 1: Wahyu Hidayat | wahyukejang70@gmail.com | sandi: petugaslapangan@1 | Senin & Kamis
        $petugas1 = User::updateOrCreate(
            ['email' => 'wahyukejang70@gmail.com'],
            [
                'name' => 'Wahyu Hidayat',
                'phone' => '081298765432',
                'role' => 'petugas',
                'assigned_rw' => 'RW 01, 02, 03, 11, 12, 16',
                'schedule_days' => 'Senin & Kamis',
                'password' => Hash::make('petugaslapangan@1'),
            ]
        );

        // Petugas 2: Ipul | petugas2@sidash.com | sandi: petugaslapangan@2 | Selasa & Jumat
        $petugas2 = User::updateOrCreate(
            ['email' => 'petugas2@sidash.com'],
            [
                'name' => 'Ipul',
                'phone' => '081345678910',
                'role' => 'petugas',
                'assigned_rw' => 'RW 04, 05, 06, 09, 13',
                'schedule_days' => 'Selasa & Jumat',
                'password' => Hash::make('petugaslapangan@2'),
            ]
        );

        // Petugas 3: Gunawan | petugas3@sidash.com | sandi: petugaslapangan@3 | Rabu & Sabtu
        $petugas3 = User::updateOrCreate(
            ['email' => 'petugas3@sidash.com'],
            [
                'name' => 'Gunawan',
                'phone' => '081567890123',
                'role' => 'petugas',
                'assigned_rw' => 'RW 07, 08, 10, 14, 15',
                'schedule_days' => 'Rabu & Sabtu',
                'password' => Hash::make('petugaslapangan@3'),
            ]
        );

        // 3. Akun Warga Desa
        $warga1 = User::updateOrCreate(
            ['email' => 'warga@sidash.com'],
            [
                'name' => 'Siti Nurhaliza (Warga Desa)',
                'phone' => '085678901234',
                'role' => 'warga',
                'password' => Hash::make('password'),
            ]
        );

        $warga2 = User::updateOrCreate(
            ['email' => 'warga2@sidash.com'],
            [
                'name' => 'Rahmat Hidayat (Warga Desa)',
                'phone' => '087789012345',
                'role' => 'warga',
                'password' => Hash::make('password'),
            ]
        );

        // 4. Seed Jadwal Pengambilan Sampah Lengkap 16 RW (RW 01 s.d 16) Selaras dengan 3 Petugas Lapangan
        $schedules = [
            [
                'rw' => '01',
                'area_name' => 'Dusun Krajan Barat (RT 01 - 06)',
                'days' => 'Senin & Kamis',
                'time_slot' => '07:30 - 09:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga (Organik & Anorganik)',
                'officer_name' => 'Wahyu Hidayat & Armada Tossa 01',
                'status' => 'Aktif',
                'notes' => 'Harap letakkan tempat sampah di depan pagar sebelum pukul 07:00 WIB.',
            ],
            [
                'rw' => '02',
                'area_name' => 'Dusun Krajan Timur (RT 01 - 05)',
                'days' => 'Senin & Kamis',
                'time_slot' => '09:30 - 11:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga (Organik & Anorganik)',
                'officer_name' => 'Wahyu Hidayat & Armada Tossa 01',
                'status' => 'Aktif',
                'notes' => 'Pemisahan botol plastik dan kaleng sangat dianjurkan.',
            ],
            [
                'rw' => '03',
                'area_name' => 'Dusun Sukamaju Permai (RT 01 - 08)',
                'days' => 'Senin & Kamis',
                'time_slot' => '13:00 - 15:30 WIB',
                'waste_type' => 'Organik, Daun & Dahan Kebun',
                'officer_name' => 'Wahyu Hidayat & Armada Tossa 01',
                'status' => 'Aktif',
                'notes' => 'Ranting pohon harus diikat rapi maksimal panjang 1 meter.',
            ],
            [
                'rw' => '04',
                'area_name' => 'Dusun Karangrejo Utara (RT 01 - 04)',
                'days' => 'Selasa & Jumat',
                'time_slot' => '07:30 - 09:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga (Organik & Anorganik)',
                'officer_name' => 'Ipul & Armada Tossa 02',
                'status' => 'Aktif',
                'notes' => 'Jadwal hari Jumat selesai sebelum Sholat Jumat (11:00 WIB).',
            ],
            [
                'rw' => '05',
                'area_name' => 'Dusun Karangrejo Selatan (RT 01 - 06)',
                'days' => 'Selasa & Jumat',
                'time_slot' => '09:30 - 11:00 WIB',
                'waste_type' => 'Sampah Rumah Tangga (Organik & Anorganik)',
                'officer_name' => 'Ipul & Armada Tossa 02',
                'status' => 'Aktif',
                'notes' => 'Dilarang membuang puing bangunan/pecahan kaca tanpa pelindung.',
            ],
            [
                'rw' => '06',
                'area_name' => 'Dusun Melati Asri (RT 01 - 05)',
                'days' => 'Selasa & Jumat',
                'time_slot' => '13:00 - 15:30 WIB',
                'waste_type' => 'Sampah Kering & Daur Ulang Bank Sampah',
                'officer_name' => 'Ipul & Armada Tossa 02',
                'status' => 'Aktif',
                'notes' => 'Pengambilan khusus kardus, botol plastik, dan minyak jelantah terpisah.',
            ],
            [
                'rw' => '07',
                'area_name' => 'Dusun Waringin Jaya (RT 01 - 07)',
                'days' => 'Rabu & Sabtu',
                'time_slot' => '07:30 - 09:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga (Organik & Anorganik)',
                'officer_name' => 'Gunawan & Armada Tossa 03',
                'status' => 'Aktif',
                'notes' => 'Tong sampah harap diberi penutup agar tidak berceceran saat hujan.',
            ],
            [
                'rw' => '08',
                'area_name' => 'Dusun Mekar Sari (RT 01 - 06)',
                'days' => 'Rabu & Sabtu',
                'time_slot' => '09:30 - 11:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga (Organik & Anorganik)',
                'officer_name' => 'Gunawan & Armada Tossa 03',
                'status' => 'Aktif',
                'notes' => 'Armada melewati gang sempit menggunakan motor roda tiga (Tossa).',
            ],
            [
                'rw' => '09',
                'area_name' => 'Kawasan Pasar Desa & Pertokoan (RT 01 - 04)',
                'days' => 'Selasa & Jumat',
                'time_slot' => '06:00 - 08:00 & 16:00 - 17:30 WIB',
                'waste_type' => 'Sampah Pasar, Sayuran & Organik',
                'officer_name' => 'Ipul & Armada Tossa 02',
                'status' => 'Aktif',
                'notes' => 'Pengambilan pagi & sore untuk menjaga higienitas kawasan pasar desa.',
            ],
            [
                'rw' => '10',
                'area_name' => 'Perumahan Graha Desa Indah (RT 01 - 08)',
                'days' => 'Rabu & Sabtu',
                'time_slot' => '13:00 - 15:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga & Residu',
                'officer_name' => 'Gunawan & Armada Tossa 03',
                'status' => 'Aktif',
                'notes' => 'Pengambilan door-to-door di seluruh blok perumahan.',
            ],
            [
                'rw' => '11',
                'area_name' => 'Dusun Sumberagung Hilir (RT 01 - 05)',
                'days' => 'Senin & Kamis',
                'time_slot' => '10:30 - 12:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga & Pertanian Ringan',
                'officer_name' => 'Wahyu Hidayat & Armada Tossa 01',
                'status' => 'Aktif',
                'notes' => 'Pos Tempat Pembuangan Sementara (TPS) 11 dibersihkan tuntas.',
            ],
            [
                'rw' => '12',
                'area_name' => 'Dusun Sumberagung Hulu (RT 01 - 06)',
                'days' => 'Senin & Kamis',
                'time_slot' => '08:00 - 10:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga & Organik',
                'officer_name' => 'Wahyu Hidayat & Armada Tossa 01',
                'status' => 'Aktif',
                'notes' => 'Area lereng bukit, pengangkutan dilakukan dengan motor tossa.',
            ],
            [
                'rw' => '13',
                'area_name' => 'Dusun Kencana Asri (RT 01 - 05)',
                'days' => 'Selasa & Jumat',
                'time_slot' => '08:30 - 10:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga & Daur Ulang',
                'officer_name' => 'Ipul & Armada Tossa 02',
                'status' => 'Aktif',
                'notes' => 'Masyarakat aktif mengumpulkan sampah botol di TPS 13.',
            ],
            [
                'rw' => '14',
                'area_name' => 'Kawasan Industri Kecil & Sentra UMKM (RT 01 - 04)',
                'days' => 'Rabu & Sabtu',
                'time_slot' => '14:00 - 16:30 WIB',
                'waste_type' => 'Sisa Produksi Non-B3 & Kardus Kemasan',
                'officer_name' => 'Gunawan & Armada Tossa 03',
                'status' => 'Aktif',
                'notes' => 'Hanya sampah kering dan non-kimiawi yang dilayani armada desa.',
            ],
            [
                'rw' => '15',
                'area_name' => 'Dusun Tegalmulyo Permai (RT 01 - 07)',
                'days' => 'Rabu & Sabtu',
                'time_slot' => '08:00 - 10:30 WIB',
                'waste_type' => 'Sampah Rumah Tangga & Organik',
                'officer_name' => 'Gunawan & Armada Tossa 03',
                'status' => 'Aktif',
                'notes' => 'Pengangkutan mencakup gang dan jalan lingkar dusun.',
            ],
            [
                'rw' => '16',
                'area_name' => 'Dusun Randu Indah Perbatasan (RT 01 - 05)',
                'days' => 'Senin & Kamis',
                'time_slot' => '14:00 - 16:00 WIB',
                'waste_type' => 'Sampah Rumah Tangga & Residu',
                'officer_name' => 'Wahyu Hidayat & Armada Tossa 01',
                'status' => 'Aktif',
                'notes' => 'Titik kumpul utama TPS 16 di perbatasan jalan raya dibersihkan tuntas.',
            ],
        ];

        foreach ($schedules as $scheduleData) {
            Schedule::updateOrCreate(
                ['rw' => $scheduleData['rw']],
                $scheduleData
            );
        }

        // Folder storage
        $complaintsDir = storage_path('app/public/complaints');
        $completionsDir = storage_path('app/public/completions');
        File::ensureDirectoryExists($complaintsDir);
        File::ensureDirectoryExists($completionsDir);

        $sampleTrashPath = $complaintsDir.'/sample-trash.jpg';
        $sampleCleanPath = $completionsDir.'/sample-clean.jpg';

        if (! File::exists($sampleTrashPath)) {
            $im = imagecreatetruecolor(600, 400);
            $bg = imagecolorallocate($im, 245, 158, 11);
            $textColor = imagecolorallocate($im, 255, 255, 255);
            imagefilledrectangle($im, 0, 0, 600, 400, $bg);
            imagestring($im, 5, 140, 180, 'FOTO BUKTI SAMPAH BELUM DIANGKUT', $textColor);
            imagestring($im, 4, 180, 210, 'SIDASH - Sistem Informasi Desa', $textColor);
            imagejpeg($im, $sampleTrashPath, 85);
            imagedestroy($im);
        }

        if (! File::exists($sampleCleanPath)) {
            $im = imagecreatetruecolor(600, 400);
            $bg = imagecolorallocate($im, 16, 185, 129);
            $textColor = imagecolorallocate($im, 255, 255, 255);
            imagefilledrectangle($im, 0, 0, 600, 400, $bg);
            imagestring($im, 5, 130, 180, 'FOTO BUKTI SAMPAH SUDAH DIBERSIHKAN', $textColor);
            imagestring($im, 4, 180, 210, 'Status: COMPLETED (SELESAI)', $textColor);
            imagejpeg($im, $sampleCleanPath, 85);
            imagedestroy($im);
        }

        // 5. Seed Contoh Pengaduan
        Complaint::updateOrCreate(
            ['ticket_number' => 'LAP-20261114-001'],
            [
                'user_id' => $warga1->id,
                'rw' => '01',
                'rt' => '03',
                'address_detail' => 'Jalan Mawar No. 14, Gang Melati, depan warung Bu Siti',
                'description' => 'Jadwal hari Kamis kemarin sampah belum terangkut sama sekali sampai hari ini. Tumpukan kantong sampah sudah mulai berserakan di depan pagar rumah dan menimbulkan bau tidak sedap.',
                'photo_evidence' => 'complaints/sample-trash.jpg',
                'status' => 'pending',
                'created_at' => now()->subHours(5),
            ]
        );

        Complaint::updateOrCreate(
            ['ticket_number' => 'LAP-20261114-002'],
            [
                'user_id' => $warga2->id,
                'rw' => '04',
                'rt' => '02',
                'address_detail' => 'Jalan Kenanga No. 8B, dekat Lapangan Voli Karangrejo',
                'description' => 'Sampah dedaunan dan sisa potongan dahan warga belum dijemput armada Tossa sejak kemarin pagi.',
                'photo_evidence' => 'complaints/sample-trash.jpg',
                'status' => 'processing',
                'assigned_to' => $petugas2->id,
                'assigned_at' => now()->subHours(2),
                'admin_notes' => 'Petugas Ipul segera meluncur ke lokasi dengan Armada Tossa 02.',
                'created_at' => now()->subHours(7),
            ]
        );

        Complaint::updateOrCreate(
            ['ticket_number' => 'LAP-20261114-003'],
            [
                'user_id' => $warga1->id,
                'rw' => '07',
                'rt' => '04',
                'address_detail' => 'Jalan Waringin Indah No. 22',
                'description' => 'Tong sampah umum di tikungan gang terisi penuh dan tumpah ke badan jalan.',
                'photo_evidence' => 'complaints/sample-trash.jpg',
                'status' => 'completed',
                'assigned_to' => $petugas3->id,
                'assigned_at' => now()->subDays(1),
                'admin_notes' => 'Sudah diverifikasi dan ditugaskan ke Gunawan.',
                'completion_photo' => 'completions/sample-clean.jpg',
                'completion_notes' => 'Sampah telah diangkut bersih menggunakan Armada Tossa 03, area telah disapu bersih kembali.',
                'completed_at' => now()->subHours(12),
                'created_at' => now()->subDays(1)->subHours(3),
            ]
        );

        // 6. Seed Kritik & Saran
        Feedback::updateOrCreate(
            ['email' => 'warga@sidash.com'],
            [
                'user_id' => $warga1->id,
                'name' => 'Siti Nurhaliza',
                'phone' => '085678901234',
                'subject' => 'Apresiasi Petugas & Usulan Tambahan Tong Sampah Organik',
                'category' => 'Fasilitas & Sarana',
                'message' => 'Terima kasih atas respons cepat tim kebersihan desa. Mohon usulan agar di perempatan RW 01 disediakan tong sampah pilah organik dan anorganik yang permanen.',
                'rating' => 5,
                'created_at' => now()->subDays(2),
            ]
        );
    }
}
