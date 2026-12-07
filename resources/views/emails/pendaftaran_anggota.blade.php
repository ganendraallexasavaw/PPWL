<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu Tanda Anggota Resmi KMID</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            margin: 0;
            padding: 24px;
            color: #1e293b;
        }
        .container {
            max-width: 580px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        .header {
            background: linear-gradient(135deg, #0052D4 0%, #1E6BFF 100%);
            color: #ffffff;
            padding: 32px 28px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 8px 0 0 0;
            font-size: 13px;
            color: #e0e7ff;
        }
        .badge {
            display: inline-block;
            background-color: #FFA000;
            color: #0f172a;
            padding: 5px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            margin-top: 14px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .content {
            padding: 28px;
        }
        .greeting {
            font-size: 16px;
            font-weight: bold;
            color: #0f172a;
            margin-bottom: 12px;
        }
        .intro-text {
            font-size: 13px;
            line-height: 1.6;
            color: #475569;
            margin-bottom: 20px;
        }
        .card-detail {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
        }
        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #e2e8f0;
            font-size: 13px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            color: #64748b;
            font-weight: 500;
        }
        .detail-value {
            color: #0f172a;
            font-weight: 700;
            text-align: right;
        }
        .account-box {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 10px;
            padding: 12px 16px;
            margin-bottom: 20px;
            font-size: 12px;
            color: #1e3a8a;
        }
        .btn-wrapper {
            text-align: center;
            margin: 28px 0;
        }
        .btn {
            display: inline-block;
            background: #0052D4;
            color: #ffffff !important;
            text-decoration: none;
            padding: 12px 28px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: bold;
            box-shadow: 0 4px 10px rgba(0, 82, 212, 0.25);
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 20px;
            text-align: center;
            font-size: 11px;
            color: #94a3b8;
            line-height: 1.5;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header KMID -->
        <div class="header">
            <h1>KOMUNITAS MAHASISWA INOVASI DIGITAL (KMID)</h1>
            <p>Pusat Riset Terapan & Perpustakaan Digital Mahasiswa</p>
            <div class="badge">Kartu Tanda Anggota Resmi</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">Halo, {{ $anggota->nama }}! 👋</div>
            <p class="intro-text">
                Selamat! Anda telah resmi terdaftar sebagai anggota <strong>Komunitas Mahasiswa Inovasi Digital (KMID)</strong>. Nomor tanda anggota resmi Anda telah diterbitkan oleh sistem dan dapat langsung digunakan untuk meminjam buku referensi pustaka kami.
            </p>

            <!-- Card Detail Keanggotaan -->
            <div class="card-detail">
                <div class="detail-row">
                    <span class="detail-label">Nomor Anggota Resmi</span>
                    <span class="detail-value" style="color: #0052D4; font-size: 14px;">{{ $anggota->nomor_anggota }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Nama Lengkap</span>
                    <span class="detail-value">{{ $anggota->nama }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Email Terdaftar</span>
                    <span class="detail-value">{{ $anggota->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">No. WhatsApp / HP</span>
                    <span class="detail-value">{{ $anggota->no_telp }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Program Studi / Jurusan</span>
                    <span class="detail-value">{{ $anggota->jurusan ?? 'Mahasiswa' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Tanggal Terdaftar</span>
                    <span class="detail-value">{{ date('d F Y') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Status Keanggotaan</span>
                    <span class="detail-value" style="color: #10b981;">Aktif (Terverifikasi)</span>
                </div>
            </div>

            <!-- Akun Login Otomatis -->
            <div class="account-box">
                <strong>Informasi Akun Login Anda:</strong>
                <div style="margin-top: 4px;">• Email: <strong>{{ $anggota->email }}</strong></div>
                <div>• Password Default: <strong style="font-family: monospace;">password123</strong></div>
                <div style="margin-top: 4px; font-size: 11px; color: #475569;">Gunakan akun di atas untuk login jika ingin mengajukan peminjaman buku perpustakaan.</div>
            </div>

            <p class="intro-text" style="font-size: 12px; color: #64748b;">
                <strong>Panduan Peminjaman:</strong> Kunjungi menu <em>Katalog Buku</em>, cari literatur riset atau materi praktikum yang Anda butuhkan, lalu klik tombol <em>Pinjam Buku</em>.
            </p>

            <div class="btn-wrapper">
                <a href="{{ url('/buku') }}" class="btn">Jelajahi Katalog Buku KMID &rarr;</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0 0 4px 0;"><strong>Komunitas Mahasiswa Inovasi Digital (KMID) &bull; Perpustakaan</strong></p>
            <p style="margin: 0;">Email ini diproses dan dikirimkan secara otomatis di latar belakang menggunakan worker <strong>Laravel Queue</strong>.</p>
        </div>
    </div>
</body>
</html>
