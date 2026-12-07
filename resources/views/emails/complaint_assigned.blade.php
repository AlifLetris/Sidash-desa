<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Penugasan Pengangkutan Sampah - SIDASH</title>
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
            width: 130px;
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
            <h1>SIDASH DESA</h1>
            <p>Sistem Informasi Penanganan & Pengangkutan Sampah Desa</p>
        </div>

        <div class="content">
            <span class="badge">PENUGASAN LAPANGAN BARU</span>
            <h2 style="margin: 0 0 12px; font-size: 18px; color: #09090b;">Halo {{ $officer->name }} (Petugas Lapangan),</h2>
            <p style="font-size: 14px; line-height: 1.6; color: #27272a;">
                Halo Petugas, ada pengaduan sampah baru dari warga di <strong>RW {{ $rw }}</strong> (RT {{ $rt }}) yang belum diambil dan memerlukan tindakan segera. Admin Desa telah menugaskan Anda untuk melakukan pengecekan dan pengangkutan sampah di lokasi tersebut.
            </p>

            <div class="card">
                <div class="item-row">
                    <strong>No. Tiket:</strong> <span style="font-weight: 700; color: #09090b;">#{{ $complaint->ticket_number }}</span>
                </div>
                <div class="item-row">
                    <strong>Wilayah Target:</strong> <span style="display: inline-block; background-color: #09090b; color: #ffffff; padding: 2px 8px; border-radius: 6px; font-weight: 700; font-size: 12px;">RW {{ $rw }} / RT {{ $rt }}</span>
                </div>
                <div class="item-row">
                    <strong>Warga Pelapor:</strong> {{ $citizenName ?? ($complaint->user->name ?? 'Warga') }} ({{ $citizenPhone ?? ($complaint->user->phone ?? 'No telp tidak tercatat') }})
                </div>
                <div class="item-row">
                    <strong>Titik Penumpukan:</strong> {{ $complaint->address_detail ?: '-' }}
                </div>
                <div class="item-row">
                    <strong>Waktu Dilaporkan:</strong> {{ $complaint->created_at ? $complaint->created_at->format('d/m/Y H:i') : '-' }} WIB
                </div>
                <div class="item-row">
                    <strong>Waktu Ditugaskan:</strong> {{ $complaint->assigned_at ? $complaint->assigned_at->format('d/m/Y H:i') : now()->format('d/m/Y H:i') }} WIB
                </div>
                <div class="item-row" style="margin-top: 12px; border-top: 1px dashed #d4d4d8; padding-top: 10px;">
                    <strong>Keluhan Warga:</strong>
                    <p style="margin: 6px 0 0; color: #09090b; font-style: italic;">"{{ $complaint->description }}"</p>
                </div>
                @if($complaint->admin_notes)
                <div class="item-row" style="margin-top: 10px;">
                    <strong>Catatan Admin:</strong>
                    <p style="margin: 4px 0 0; color: #27272a;">{{ $complaint->admin_notes }}</p>
                </div>
                @endif
            </div>

            <p style="font-size: 13px; color: #52525b; line-height: 1.5;">
                Silakan buka aplikasi SIDASH, klik tombol <strong>"Mulai Tangani"</strong> saat Anda bergerak menuju lokasi RW {{ $rw }}, lalu unggah <strong>Foto Bukti Bersih</strong> untuk menyelesaikan penugasan.
            </p>

            <div style="text-align: center; margin-top: 24px;">
                <a href="{{ url('/petugas/tasks') }}" class="btn">Buka Dashboard Petugas & Mulai Tugas</a>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0;">Email otomatis dari Aplikasi SIDASH Desa. Jangan membalas email ini.</p>
            <p style="margin: 4px 0 0;">&copy; 2026 SIDASH Desa Pedurungan - Sistem Informasi Sampah Desa.</p>
        </div>
    </div>
</body>
</html>
