<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body {
            margin: 0;
            background: #eef4fa;
            color: #102a43;
            padding: 16px 16px 104px;
        }
        .phone-shell {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 22px 18px 28px;
            box-shadow: 0 14px 36px rgba(16, 42, 67, 0.08);
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 14px;
        }
        .header h1 {
            margin: 0;
            font-size: 26px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.4px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 12px;
            color: #7b8d9e;
        }
        .notif-btn {
            position: relative;
            width: 38px;
            height: 38px;
            border-radius: 12px;
            background: #f4f8fc;
            border: 1px solid #e2ecf7;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            color: #14365d;
            font-size: 17px;
        }
        .notif-dot {
            position: absolute;
            top: 7px;
            right: 8px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0d7cf2;
        }
        .search-box {
            display: flex;
            align-items: center;
            gap: 8px;
            background: #ffffff;
            border: 1px solid #dce6f2;
            border-radius: 14px;
            padding: 10px 14px;
            margin-bottom: 16px;
        }
        .search-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 13px;
            color: #102a43;
            background: transparent;
        }
        .active-queue-card {
            background: linear-gradient(135deg, #1b78f2 0%, #0d63d8 100%);
            color: #ffffff;
            border-radius: 20px;
            padding: 16px 18px;
            margin-bottom: 18px;
            box-shadow: 0 10px 22px rgba(27, 120, 242, 0.24);
        }
        .active-queue-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
            opacity: 0.92;
        }
        .queue-pill {
            background: rgba(255, 255, 255, 0.2);
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 600;
        }
        .queue-code {
            font-size: 32px;
            font-weight: 800;
            margin: 8px 0 6px;
            letter-spacing: 0.5px;
        }
        .active-queue-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }
        .detail-btn {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            text-decoration: none;
            padding: 5px 12px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 11px;
        }
        .empty-queue-card {
            background: #eef5fc;
            border-radius: 20px;
            padding: 18px 16px;
            text-align: center;
            margin-bottom: 18px;
        }
        .empty-queue-card .icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #dcebfa;
            color: #0d7cf2;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            margin-bottom: 6px;
        }
        .empty-queue-card h3 {
            margin: 0 0 4px;
            font-size: 14px;
            color: #14365d;
        }
        .empty-queue-card p {
            margin: 0 0 12px;
            font-size: 11px;
            color: #6b7f94;
        }
        .cta-blue {
            display: inline-block;
            background: #0d7cf2;
            color: #ffffff;
            text-decoration: none;
            padding: 9px 16px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: 700;
        }
        .poli-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 18px;
            text-align: center;
        }
        .poli-link {
            text-decoration: none;
            color: #1e3a5f;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .poli-icon {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 700;
        }
        .poli-label {
            font-size: 11px;
            font-weight: 600;
            color: #334e68;
        }
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 20px;
        }
        .stat-box {
            border-radius: 16px;
            padding: 12px 10px;
            text-align: center;
        }
        .stat-icon {
            width: 28px;
            height: 28px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.75);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            margin-bottom: 6px;
        }
        .stat-title {
            font-size: 10px;
            color: #486581;
            font-weight: 600;
        }
        .stat-num {
            font-size: 16px;
            font-weight: 800;
            color: #102a43;
            margin-top: 2px;
        }
        .section-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 10px;
        }
        .section-head h2 {
            margin: 0;
            font-size: 14px;
            font-weight: 700;
            color: #14365d;
        }
        .section-head a {
            font-size: 11px;
            font-weight: 600;
            color: #0d7cf2;
            text-decoration: none;
        }
        .doctor-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #eef5fc;
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 10px;
            text-decoration: none;
            color: inherit;
        }
        .doctor-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .doctor-avatar {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: #ffffff;
            color: #0d7cf2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 14px;
            flex-shrink: 0;
        }
        .doctor-name {
            font-size: 13px;
            font-weight: 700;
            color: #102a43;
        }
        .doctor-spec {
            font-size: 11px;
            color: #627d98;
        }
        .doctor-meta {
            font-size: 10px;
            color: #486581;
            margin-top: 4px;
        }
        .confirm-badge {
            background: #dcfce7;
            color: #15803d;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            display: inline-block;
            margin-bottom: 6px;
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
            padding: 0 12px 8px;
            pointer-events: none;
        }
        .bottom-nav {
            pointer-events: auto;
            width: 100%;
            max-width: 420px;
            background: #0d7cf2;
            border-radius: 18px 18px 34px 34px;
            padding: 9px 14px 11px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 10px 24px rgba(13, 124, 242, 0.34);
        }
        .nav-item {
            color: rgba(255, 255, 255, 0.88);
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
            font-weight: 800;
        }
        .nav-item span.ico {
            font-size: 17px;
            line-height: 1;
        }
    </style>
</head>
<body>
    @php
        $firstName = \Illuminate\Support\Str::before(auth()->user()->name, ' ');
        $unreadCount = \App\Models\Notification::where('user_id', auth()->id())->where('is_read', false)->count();
        $totalPasien = \App\Models\User::where('role', 'pasien')->count();
        $totalDokter = \App\Models\Dokter::count();
        $jadwalHariIni = \App\Models\Antrean::whereDate('visit_date', now()->toDateString())->count();
        $palette = [
            ['bg' => '#e3f0ff', 'color' => '#0d7cf2', 'ico' => '+'],
            ['bg' => '#e5f7ea', 'color' => '#16a34a', 'ico' => 'G'],
            ['bg' => '#f8e6f3', 'color' => '#c026d3', 'ico' => 'K'],
            ['bg' => '#f1ecff', 'color' => '#7c3aed', 'ico' => 'L'],
        ];
    @endphp

    <div class="phone-shell">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="header">
            <div>
                <h1>Halo, {{ $firstName }}.</h1>
                <p>Selamat datang di sistem informasi kesehatan.</p>
            </div>
            <a href="{{ route('pasien.profile.edit', ['view' => 'notifikasi']) }}" class="notif-btn" title="Notifikasi">
                <span>&#128276;</span>
                @if ($unreadCount > 0)
                    <span class="notif-dot"></span>
                @endif
            </a>
        </div>

        <div class="search-box">
            <span style="color:#8fa1b3; font-size:14px;">&#128269;</span>
            <input id="dashboardSearch" type="text" placeholder="Cari pasien, dokter, atau menu...">
        </div>

        @if (isset($antreanAktif) && $antreanAktif)
            <div class="active-queue-card">
                <div class="active-queue-top">
                    <span class="queue-pill">Antrean Aktif</span>
                    <span>{{ $antreanAktif->poli->name ?? 'Poliklinik' }}</span>
                </div>
                <div class="queue-code">{{ $antreanAktif->queue_code }}</div>
                <div class="active-queue-bottom">
                    <span>Jadwal: {{ $antreanAktif->session_time }}</span>
                    <a href="{{ route('pasien.antreans.show', $antreanAktif->id) }}" class="detail-btn">Detail</a>
                </div>
            </div>
        @else
            <div class="empty-queue-card">
                <div class="icon-badge">&#128197;</div>
                <h3>Belum Ada Antrean Aktif</h3>
                <p>Kamu belum mendaftar konsultasi dokter hari ini.</p>
                <a href="{{ route('pasien.antreans.create') }}" class="cta-blue">+ Daftar Konsultasi Sekarang</a>
            </div>
        @endif

        <div class="poli-row">
            @foreach (($polis ?? collect())->take(4) as $idx => $poli)
                @php $st = $palette[$idx % count($palette)]; @endphp
                <a href="{{ route('pasien.antreans.create', ['poli_id' => $poli->id]) }}" class="poli-link searchable-item">
                    <div class="poli-icon" style="background: {{ $st['bg'] }}; color: {{ $st['color'] }};">
                        {{ $st['ico'] }}
                    </div>
                    <span class="poli-label">{{ strtolower($poli->name) }}</span>
                </a>
            @endforeach
        </div>

        <div class="stats-row">
            <div class="stat-box" style="background:#e8f2fc;">
                <div class="stat-icon">&#128100;</div>
                <div class="stat-title">Total Pasien</div>
                <div class="stat-num">{{ $totalPasien }}</div>
            </div>
            <div class="stat-box" style="background:#e4f7ea;">
                <div class="stat-icon">&#129658;</div>
                <div class="stat-title">Dokter Aktif</div>
                <div class="stat-num">{{ $totalDokter }}</div>
            </div>
            <div class="stat-box" style="background:#e8f2fc;">
                <div class="stat-icon">&#128197;</div>
                <div class="stat-title">Jadwal Hari Ini</div>
                <div class="stat-num">{{ $jadwalHariIni }}</div>
            </div>
        </div>

        <div class="section-head">
            <h2>Jadwal Dokter Hari Ini</h2>
            <a href="{{ route('pasien.polis.index') }}">Lihat Semua &rarr;</a>
        </div>

        @forelse (($dokters ?? collect())->take(3) as $dokter)
            @php
                $times = array_filter(array_map('trim', explode(',', (string) $dokter->session_times)));
                $firstTime = $times[0] ?? '08.00';
            @endphp
            <a href="{{ route('pasien.dokters.show', $dokter->id) }}" class="doctor-card searchable-item">
                <div class="doctor-left">
                    <div class="doctor-avatar">dr</div>
                    <div>
                        <div class="doctor-name">{{ $dokter->name }}</div>
                        <div class="doctor-spec">{{ $dokter->specialist }}</div>
                        <div class="doctor-meta">&#128197; {{ optional($dokter->visit_date)->format('M d, Y') ?? now()->format('M d, Y') }} &nbsp; &#128336; {{ $firstTime }}</div>
                    </div>
                </div>
                <div style="text-align:right;">
                    <span class="confirm-badge">Confirmed</span>
                    <div style="color:#627d98; font-size:16px; font-weight:700;">&rsaquo;</div>
                </div>
            </a>
        @empty
            <p style="font-size:12px; color:#7b8d9e;">Belum ada jadwal dokter tersedia.</p>
        @endforelse
    </div>

    <div class="bottom-nav-wrap">
        <nav class="bottom-nav">
            <a href="{{ route('pasien.dashboard') }}" class="nav-item active">
                <span class="ico">&#127968;</span>
                <span>Home</span>
            </a>
            <a href="{{ route('pasien.polis.index') }}" class="nav-item">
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

    <script>
        document.getElementById('dashboardSearch')?.addEventListener('input', function (e) {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.searchable-item, .doctor-card').forEach(el => {
                const match = el.innerText.toLowerCase().includes(q);
                el.style.display = match ? '' : 'none';
            });
        });
    </script>
</body>
</html>
