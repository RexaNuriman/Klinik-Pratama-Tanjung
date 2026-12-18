<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bukti Booking - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body {
            margin: 0;
            background: #eef4fa;
            color: #102a43;
            padding: 16px 16px 96px;
        }
        .phone-shell {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 22px 20px 28px;
            box-shadow: 0 14px 36px rgba(16, 42, 67, 0.08);
        }
        .back-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            color: #102a43;
            text-decoration: none;
            font-size: 20px;
            font-weight: 700;
        }
        .title-wrap {
            text-align: center;
            margin: 6px 0 16px;
        }
        .title-wrap h1 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: 0.3px;
        }
        .title-wrap p {
            margin: 6px 0 0;
            font-size: 13px;
            color: #627d98;
        }
        .check-wrap {
            display: flex;
            justify-content: center;
            margin: 18px 0 22px;
        }
        .check-circle {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            background: #6db33f;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 42px;
            font-weight: 800;
            box-shadow: 0 10px 24px rgba(109, 179, 63, 0.25);
        }
        .detail-box {
            background: #eef5fc;
            border-radius: 20px;
            padding: 14px 16px;
            margin-bottom: 20px;
        }
        .detail-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 11px 2px;
            border-bottom: 1px solid #d7e5f4;
            font-size: 13px;
        }
        .detail-row:last-child {
            border-bottom: none;
        }
        .detail-label {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #102a43;
            font-weight: 700;
        }
        .detail-value {
            color: #334e68;
            font-weight: 600;
            text-align: right;
        }
        .code-highlight {
            color: #1d76e8;
            font-weight: 800;
        }
        .btn-primary {
            display: block;
            width: 100%;
            text-align: center;
            background: #0d7cf2;
            color: #ffffff;
            text-decoration: none;
            padding: 13px 16px;
            border-radius: 14px;
            font-size: 14px;
            font-weight: 700;
            margin-bottom: 10px;
        }
        .btn-secondary {
            display: block;
            width: 100%;
            text-align: center;
            background: #f1f5f9;
            color: #486581;
            text-decoration: none;
            padding: 12px 16px;
            border-radius: 14px;
            font-size: 13px;
            font-weight: 600;
        }
        .alert-success {
            background: #e7f8ee;
            color: #166534;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }
        .bottom-nav-wrap {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            justify-content: center;
            padding: 0 12px 10px;
            pointer-events: none;
        }
        .bottom-nav {
            pointer-events: auto;
            width: 100%;
            max-width: 420px;
            background: #1d76e8;
            border-radius: 24px 24px 28px 28px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 10px 24px rgba(29, 118, 232, 0.32);
        }
        .nav-item {
            color: rgba(255, 255, 255, 0.82);
            text-decoration: none;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            font-size: 10px;
            font-weight: 600;
        }
        .nav-item.active {
            color: #ffffff;
        }
        .nav-item span.ico {
            font-size: 16px;
            line-height: 1;
        }
    </style>
</head>
<body>
    <div class="phone-shell">
        <a href="{{ route('pasien.dashboard') }}" class="back-btn" title="Kembali">&larr;</a>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if (! $antrean)
            <div class="title-wrap">
                <h1>DATA TIDAK DITEMUKAN</h1>
                <p>Data booking antrean yang dicari tidak tersedia.</p>
            </div>
            <a href="{{ route('pasien.antreans.index') }}" class="btn-primary">Cek Antrean</a>
            <a href="{{ route('pasien.dashboard') }}" class="btn-secondary">Kembali ke Beranda</a>
        @else
            <div class="title-wrap">
                <h1>BOOKING BERHASIL</h1>
                <p>Jadwal konsultasi anda berhasil dipesan.</p>
            </div>

            <div class="check-wrap">
                <div class="check-circle">&#10003;</div>
            </div>

            <div class="detail-box">
                <div class="detail-row">
                    <span class="detail-label"><span>&#128100;</span><span>Nama pasien</span></span>
                    <span class="detail-value">{{ $antrean->user->name ?? auth()->user()->name }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><span>&#129658;</span><span>Dokter</span></span>
                    <span class="detail-value">{{ $antrean->dokter->name ?? ($antrean->poli->name ?? '-') }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><span>&#128197;</span><span>Tanggal</span></span>
                    <span class="detail-value">{{ optional($antrean->visit_date)->format('d M Y') ?? '-' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><span>&#128336;</span><span>Jam</span></span>
                    <span class="detail-value">{{ $antrean->session_time ?? '-' }}</span>
                </div>
                <div class="detail-row">
                    <span class="detail-label"><span>&#128196;</span><span>Nomer antrian</span></span>
                    <span class="detail-value code-highlight">{{ $antrean->queue_code }}</span>
                </div>
            </div>

            <a href="{{ route('pasien.antreans.index') }}" class="btn-primary">Cek Antrean</a>
            <a href="{{ route('pasien.dashboard') }}" class="btn-secondary">Kembali ke Beranda</a>
        @endif
    </div>

    <div class="bottom-nav-wrap">
        <nav class="bottom-nav">
            <a href="{{ route('pasien.dashboard') }}" class="nav-item">
                <span class="ico">&#8962;</span>
                <span>Home</span>
            </a>
            <a href="{{ route('pasien.polis.index') }}" class="nav-item">
                <span class="ico">&#128205;</span>
                <span>Explore</span>
            </a>
            <a href="{{ route('pasien.antreans.create') }}" class="nav-item active">
                <span class="ico">&#128197;</span>
                <span>Bookings</span>
            </a>
            <a href="{{ route('pasien.antreans.index') }}" class="nav-item">
                <span class="ico">&#128196;</span>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('pasien.profile.edit') }}" class="nav-item">
                <span class="ico">&#128100;</span>
                <span>Profile</span>
            </a>
        </nav>
    </div>
</body>
</html>
