<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengangkutan Sampah Selesai - SIDASH</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f4f4f5;
            margin: 0;
            padding: 24px;
            color: #18181b;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #e4e4e7;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        }
        .header {
            background-color: #09090b;
            padding: 24px;
            text-align: center;
            color: #ffffff;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 6px 0 0;
            font-size: 13px;
            color: #a1a1aa;
        }
        .content {
            padding: 28px;
        }
        .badge {
            display: inline-block;
            background-color: #09090b;
            color: #ffffff;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 12px;
        }
        .card {
            background-color: #fafafa;
            border: 1px solid #e4e4e7;
            border-radius: 8px;
            padding: 18px;
            margin: 20px 0;
        }
        .item-row {
            margin-bottom: 10px;
            font-size: 14px;
        }
        .item-row strong {
            display: inline-block;
            width: 140px;
            color: #71717a;
        }
        .btn {
            display: inline-block;
            background-color: #09090b;
            color: #ffffff !important;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 700;
            font-size: 14px;
            text-align: center;
            margin-top: 15px;
        }
        .footer {
            padding: 20px;
            background-color: #fafafa;
            text-align: center;
            font-size: 12px;
            color: #71717a;
            border-top: 1px solid #e4e4e7;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>SIDASH DESA PEDURUNGAN</h1>
            <p>Sistem Informasi Penanganan & Pengangkutan Sampah Terpadu</p>
        </div>

        <div class="content">
            <span class="badge">✅ SELESAI DIANGKUT & DIBERSIHKAN</span>
            
            <h2 style="font-size: 18px; margin-top: 0; color: #09090b;">
                Halo {{ $complaint->user->name }},
            </h2>

            <p style="font-size: 14px; line-height: 1.6; color: #3f3f46;">
                Kabar gembira! Laporan pengaduan sampah Anda di wilayah <strong>RW {{ $complaint->rw }} / RT {{ $complaint->rt }}</strong> telah selesai ditangani secara tuntas oleh petugas kebersihan desa.
            </p>

            <div class="card">
                <div class="item-row">
                    <strong>Nomor Tiket:</strong>
                    <span style="font-family: monospace; font-weight: bold; color: #09090b;">#{{ $complaint->ticket_number }}</span>
                </div>
                <div class="item-row">
                    <strong>Lokasi:</strong>
                    <span>RW {{ $complaint->rw }} / RT {{ $complaint->rt }} - {{ $complaint->address_detail }}</span>
                </div>
                <div class="item-row">
                    <strong>Petugas Penuntas:</strong>
                    <span>{{ $complaint->officer->name ?? 'Petugas Lapangan' }}</span>
                </div>
                <div class="item-row">
                    <strong>Waktu Selesai:</strong>
                    <span>{{ $complaint->completed_at ? $complaint->completed_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }} WIB</span>
                </div>
                @if($complaint->completion_notes)
                    <div class="item-row">
                        <strong>Catatan Petugas:</strong>
                        <span style="font-style: italic;">"{{ $complaint->completion_notes }}"</span>
                    </div>
                @endif
            </div>

            <p style="font-size: 14px; color: #09090b; font-weight: bold; margin-top: 20px;">
                ⭐ Berikan Rating & Ulasan Pelayanan:
            </p>
            <p style="font-size: 13px; color: #52525b; line-height: 1.5; margin-top: 4px;">
                Pendapat Anda sangat berharga bagi peningkatan mutu kebersihan Desa Pedurungan. Silakan buka aplikasi SIDASH untuk memeriksa <strong>Foto Bukti Bersih</strong> serta memberikan <strong>Rating Bintang (1-5) dan Kritik/Saran</strong>.
            </p>

            <div style="text-align: center; margin-top: 25px;">
                <a href="{{ route('warga.complaints.show', $complaint) }}" class="btn">
                    Lihat Bukti Bersih & Beri Ulasan
                </a>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0;">&copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.</p>
            <p style="margin: 4px 0 0;">Terima kasih atas partisipasi aktif Anda dalam menjaga kebersihan lingkungan bersama.</p>
        </div>
    </div>
</body>
</html>
