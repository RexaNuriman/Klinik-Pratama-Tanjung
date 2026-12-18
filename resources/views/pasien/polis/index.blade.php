<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lokasi &amp; Informasi - Klinik Pratama Tanjung</title>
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
            color: #102a43;
            text-decoration: none;
            font-size: 22px;
            font-weight: 800;
        }
        .page-title {
            margin: 6px 0 16px;
            font-size: 24px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.3px;
        }
        .location-card {
            background: #eef5fc;
            border-radius: 20px;
            padding: 12px;
            margin-bottom: 12px;
        }
        .map-box {
            background: #c5d9ef;
            border-radius: 16px;
            padding: 22px 14px 14px;
            text-align: center;
            margin-bottom: 12px;
        }
        .map-ico {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            background: #ffffff;
            color: #14365d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 14px;
            box-shadow: 0 4px 12px rgba(20, 54, 93, 0.08);
        }
        .pin-pill {
            background: #ffffff;
            border-radius: 999px;
            padding: 8px 14px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 12px;
            font-weight: 700;
            color: #14365d;
        }
        .loc-heading {
            font-size: 14px;
            font-weight: 800;
            color: #102a43;
            margin: 0 0 4px;
            padding: 0 4px;
        }
        .loc-address {
            font-size: 11px;
            line-height: 1.45;
            color: #627d98;
            margin: 0 0 12px;
            padding: 0 4px;
        }
        .btn-maps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            background: #0d7cf2;
            color: #ffffff;
            text-decoration: none;
            padding: 11px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
            box-shadow: 0 6px 14px rgba(13, 124, 242, 0.24);
        }
        .info-card {
            background: #eef5fc;
            border-radius: 18px;
            padding: 14px 16px;
            margin-bottom: 12px;
        }
        .info-title {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            font-weight: 800;
            color: #102a43;
            margin-bottom: 8px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            color: #627d98;
            margin-top: 4px;
            gap: 10px;
        }
        .info-val {
            color: #1e3a5f;
            font-weight: 700;
            text-align: right;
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

        <h1 class="page-title">Lokasi &amp; Informasi</h1>

        <div class="location-card">
            <div class="map-box">
                <div class="map-ico">&#128506;</div>
                <div class="pin-pill">
                    <span style="color:#e11d48;">&#128205;</span>
                    <span>Klinik Pratama Tanjung</span>
                </div>
            </div>

            <div class="loc-heading">Alamat Klinik</div>
            <p class="loc-address">
                Jl. Pahlawan No.78, Tanjung, Kec. Purwokerto Sel., Kabupaten Banyumas, Jawa Tengah 53144
            </p>

            <a href="https://www.google.com/maps/search/?api=1&query=Klinik+Pratama+Tanjung+Purwokerto+Selatan+Banyumas" target="_blank" rel="noopener noreferrer" class="btn-maps">
                <span>&#10148;</span>
                <span>Buka di Google Maps</span>
            </a>
        </div>

        <div class="info-card">
            <div class="info-title">
                <span>&#128336;</span>
                <span>Jam Operasional</span>
            </div>
            <div class="info-row">
                <span>Senin - Minggu:</span>
                <span class="info-val">08.00 - 20.00 WIB</span>
            </div>
        </div>

        <div class="info-card">
            <div class="info-title">
                <span>&#128222;</span>
                <span>Kontak Layanan</span>
            </div>
            <div class="info-row">
                <span>Call Center / Whatsapp:</span>
                <span class="info-val">(0281) 629458</span>
            </div>
            <div class="info-row">
                <span>Email Resmi:</span>
                <span class="info-val">pratamatanjung@gmail.com</span>
            </div>
        </div>
    </div>

    <div class="bottom-nav-wrap">
        <nav class="bottom-nav">
            <a href="{{ route('pasien.dashboard') }}" class="nav-item">
                <span class="ico">&#8962;</span>
                <span>Home</span>
            </a>
            <a href="{{ route('pasien.polis.index') }}" class="nav-item active">
                <span class="ico">&#128205;</span>
                <span>Explore</span>
            </a>
            <a href="{{ route('pasien.antreans.create') }}" class="nav-item">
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
