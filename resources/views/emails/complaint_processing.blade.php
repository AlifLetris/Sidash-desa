<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petugas Sedang Menuju Lokasi - SIDASH</title>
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
            background-color: #f4f4f5;
            color: #18181b;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            border: 1px solid #d4d4d8;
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
            <span class="badge">🚛 UPDATE STATUS: SEDANG DIPROSES</span>
            
            <h2 style="font-size: 18px; margin-top: 0; color: #09090b;">
                Halo {{ $complaint->user->name }},
            </h2>

            <p style="font-size: 14px; line-height: 1.6; color: #3f3f46;">
                Pengaduan penumpukan sampah yang Anda kirimkan telah mulai ditangani. Petugas kebersihan lapangan saat ini <strong>sedang dalam perjalanan menuju ke lokasi Anda</strong> untuk melakukan pengangkutan.
            </p>

            <div class="card">
                <div class="item-row">
                    <strong>Nomor Tiket:</strong>
                    <span style="font-family: monospace; font-weight: bold; color: #09090b;">#{{ $complaint->ticket_number }}</span>
                </div>
                <div class="item-row">
                    <strong>Wilayah:</strong>
                    <span>RW {{ $complaint->rw }} / RT {{ $complaint->rt }}</span>
                </div>
                <div class="item-row">
                    <strong>Detail Alamat:</strong>
                    <span>{{ $complaint->address_detail }}</span>
                </div>
                <div class="item-row">
                    <strong>Petugas Lapangan:</strong>
                    <span><strong>{{ $complaint->officer->name ?? 'Armada Kebersihan Desa' }}</strong></span>
                </div>
                <div class="item-row">
                    <strong>Status Saat Ini:</strong>
                    <span style="color: #09090b; font-weight: bold;">Sedang Diproses (Petugas Menuju Lokasi)</span>
                </div>
                <div class="item-row">
                    <strong>Waktu Bergerak:</strong>
                    <span>{{ $complaint->started_at ? $complaint->started_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }} WIB</span>
                </div>
            </div>

            <p style="font-size: 13px; color: #71717a; line-height: 1.5;">
                💡 <em>Catatan: Mohon pastikan akses jalan atau pagar di sekitar tumpukan sampah tidak terhalang sehingga petugas dapat segera mengangkut sampah ke armada desa.</em>
            </p>

            <div style="text-align: center; margin-top: 25px;">
                <a href="{{ route('warga.complaints.show', $complaint) }}" class="btn">
                    Pantau Status Laporan Anda
                </a>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0;">&copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.</p>
            <p style="margin: 4px 0 0;">Email ini dikirim otomatis oleh sistem notifikasi pelayanan masyarakat.</p>
        </div>
    </div>
</body>
</html>
