<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pemberitahuan Berhasil Masuk - KMID</title>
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
            padding: 30px 24px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 20px;
            font-weight: 800;
            letter-spacing: -0.5px;
        }
        .header p {
            margin: 6px 0 0 0;
            font-size: 13px;
            color: #e0e7ff;
        }
        .badge {
            display: inline-block;
            background-color: #FFA000;
            color: #0f172a;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 800;
            margin-top: 12px;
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
            margin-bottom: 20px;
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
            word-break: break-all;
        }
        .alert-box {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-radius: 10px;
            padding: 12px 16px;
            font-size: 12px;
            color: #065f46;
            margin-bottom: 24px;
            line-height: 1.5;
        }
        .btn-wrapper {
            text-align: center;
            margin: 24px 0 16px 0;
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
            <p>Pusat Riset Terapan & Perpustakaan Digital</p>
            <div class="badge">Aktivitas Masuk Terdeteksi</div>
        </div>

        <!-- Content -->
        <div class="content">
            <div class="greeting">Halo, {{ $user->name }}! 👋</div>
            <p class="intro-text">
                Akun Anda baru saja berhasil masuk (login) ke dalam sistem informasi <strong>Perpustakaan Digital KMID</strong>. Berikut adalah rincian aktivitas login Anda:
            </p>

            <!-- Card Detail Login -->
            <div class="card-detail">
                <div class="detail-row">
                    <span class="detail-label">Status Aktivitas</span>
                    <span class="detail-value" style="color: #10b981;">Berhasil Masuk (Login)</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Akun Email</span>
                    <span class="detail-value">{{ $user->email }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Waktu Masuk</span>
                    <span class="detail-value">{{ $loginTime }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Alamat IP</span>
                    <span class="detail-value" style="font-family: monospace;">{{ $ipAddress }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Peran / Level</span>
                    <span class="detail-value">{{ ucfirst($user->role ?? $user->level ?? 'User') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label">Perangkat / Browser</span>
                    <span class="detail-value" style="font-size: 11px; color: #475569; max-width: 280px;">{{ Str::limit($userAgent, 60) }}</span>
                </div>
            </div>

            <!-- Pesan Keamanan -->
            <div class="alert-box">
                <strong>Catatan Keamanan:</strong><br>
                Jika aktivitas login ini dilakukan oleh Anda, Anda tidak perlu mengambil tindakan apa pun. Jika Anda tidak mengenali aktivitas ini, segera amankan akun Anda dengan mengganti kata sandi.
            </div>

            <div class="btn-wrapper">
                <a href="{{ url('/') }}" class="btn">Buka Dashboard Perpustakaan &rarr;</a>
            </div>
        </div>

        <!-- Footer -->
        <div class="footer">
            <p style="margin: 0 0 4px 0;"><strong>Perpustakaan KMID &bull; Komunitas Mahasiswa Inovasi Digital</strong></p>
            <p style="margin: 0;">Email pemberitahuan keamanan ini dikirim secara asinkron di latar belakang menggunakan worker <strong>Laravel Queue</strong>.</p>
        </div>
    </div>
</body>
</html>
