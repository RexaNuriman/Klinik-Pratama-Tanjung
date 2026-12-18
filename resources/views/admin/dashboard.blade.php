<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Petugas - Klinik Pratama Tanjung</title>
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
            padding: 22px 18px 26px;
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
            font-size: 24px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.4px;
        }
        .header p {
            margin: 3px 0 0;
            font-size: 12px;
            color: #7b8d9e;
        }
        .header-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .logout-mini {
            background: #fee2e2;
            color: #b91c1c;
            border: none;
            border-radius: 10px;
            padding: 7px 10px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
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
        .hero-admin-card {
            background: linear-gradient(135deg, #1b78f2 0%, #0d63d8 100%);
            color: #ffffff;
            border-radius: 20px;
            padding: 16px 18px;
            margin-bottom: 18px;
            box-shadow: 0 10px 22px rgba(27, 120, 242, 0.24);
        }
        .hero-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 11px;
        }
        .pill-light {
            background: rgba(255, 255, 255, 0.22);
            padding: 3px 10px;
            border-radius: 999px;
            font-weight: 600;
        }
        .hero-count {
            font-size: 30px;
            font-weight: 800;
            margin: 8px 0 6px;
        }
        .hero-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
        }
        .hero-btn {
            background: #ffffff;
            color: #1d76e8;
            text-decoration: none;
            padding: 6px 12px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 11px;
        }
        .tools-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin-bottom: 18px;
            text-align: center;
        }
        .tool-link {
            text-decoration: none;
            color: #1e3a5f;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 6px;
        }
        .tool-icon {
            width: 50px;
            height: 50px;
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            font-weight: 800;
        }
        .tool-label {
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
            color: #1d76e8;
            text-decoration: none;
        }
        .queue-item {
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
        .code-badge {
            background: #ffffff;
            color: #1d76e8;
            font-weight: 800;
            font-size: 13px;
            padding: 10px 11px;
            border-radius: 12px;
        }
        .status-tag {
            background: #dcfce7;
            color: #15803d;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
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
    @php
        $pendingVerif = \App\Models\User::where('role', 'pasien')->where('verification_status', 'pending')->count();
        $totalPasien = \App\Models\User::where('role', 'pasien')->count();
        $totalPoli = \App\Models\Poli::count();
        $totalDokter = \App\Models\Dokter::count();
        $antreanAktifCount = \App\Models\Antrean::whereIn('status', ['scheduled', 'waiting'])->count();
        $antreanTerbaru = \App\Models\Antrean::with(['user', 'poli'])->latest()->take(3)->get();
    @endphp

    <div class="phone-shell">
        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="header">
            <div>
                <h1>Halo, Petugas.</h1>
                <p>Panel operasional Klinik Pratama Tanjung.</p>
            </div>
            <div class="header-actions">
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-mini">Keluar</button>
                </form>
            </div>
        </div>

        <div class="search-box">
            <span style="color:#8fa1b3; font-size:14px;">&#128269;</span>
            <input id="adminSearch" type="text" placeholder="Cari pasien, poli, dokter, atau antrean...">
        </div>

        <div class="hero-admin-card">
            <div class="hero-top">
                <span class="pill-light">Antrean Aktif Hari Ini</span>
                <span>{{ $pendingVerif }} Menunggu Verifikasi</span>
            </div>
            <div class="hero-count">{{ $antreanAktifCount }} Antrean</div>
            <div class="hero-bottom">
                <span>Kelola panggilan & status kunjungan</span>
                <a href="{{ route('admin.antreans.index') }}" class="hero-btn">Kelola Antrean</a>
            </div>
        </div>

        <div class="tools-grid">
            <a href="{{ route('admin.pasiens.index') }}" class="tool-link searchable-item">
                <div class="tool-icon" style="background:#e3f0ff; color:#1d76e8;">V</div>
                <span class="tool-label">verifikasi</span>
            </a>
            <a href="{{ route('admin.polis.index') }}" class="tool-link searchable-item">
                <div class="tool-icon" style="background:#e5f7ea; color:#16a34a;">P</div>
                <span class="tool-label">kelola poli</span>
            </a>
            <a href="{{ route('admin.dokters.index') }}" class="tool-link searchable-item">
                <div class="tool-icon" style="background:#f8e6f3; color:#c026d3;">D</div>
                <span class="tool-label">dokter</span>
            </a>
            <a href="{{ route('admin.antreans.index') }}" class="tool-link searchable-item">
                <div class="tool-icon" style="background:#f1ecff; color:#7c3aed;">A</div>
                <span class="tool-label">antrean</span>
            </a>
        </div>

        <div class="stats-row">
            <div class="stat-box" style="background:#e8f2fc;">
                <div class="stat-icon">&#128100;</div>
                <div class="stat-title">Total Pasien</div>
                <div class="stat-num">{{ $totalPasien }}</div>
            </div>
            <div class="stat-box" style="background:#e4f7ea;">
                <div class="stat-icon">&#127973;</div>
                <div class="stat-title">Total Poli</div>
                <div class="stat-num">{{ $totalPoli }}</div>
            </div>
            <div class="stat-box" style="background:#e8f2fc;">
                <div class="stat-icon">&#129658;</div>
                <div class="stat-title">Dokter Aktif</div>
                <div class="stat-num">{{ $totalDokter }}</div>
            </div>
        </div>

        <div class="section-head">
            <h2>Antrean Masuk Terbaru</h2>
            <a href="{{ route('admin.antreans.index') }}">Lihat Semua &rarr;</a>
        </div>

        @forelse ($antreanTerbaru as $item)
            <a href="{{ route('admin.antreans.index') }}" class="queue-item searchable-item">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="code-badge">{{ $item->queue_code }}</div>
                    <div>
                        <div style="font-size:13px; font-weight:700; color:#102a43;">{{ $item->user->name ?? 'Pasien' }}</div>
                        <div style="font-size:11px; color:#627d98;">{{ $item->poli->name ?? '-' }} &bull; {{ $item->session_time }}</div>
                    </div>
                </div>
                <span class="status-tag">{{ strtoupper($item->status) }}</span>
            </a>
        @empty
            <p style="font-size:12px; color:#7b8d9e;">Belum ada antrean masuk.</p>
        @endforelse
    </div>

    <div class="bottom-nav-wrap">
        <nav class="bottom-nav">
            <a href="{{ route('admin.dashboard') }}" class="nav-item active">
                <span class="ico">&#8962;</span>
                <span>Home</span>
            </a>
            <a href="{{ route('admin.pasiens.index') }}" class="nav-item">
                <span class="ico">&#9989;</span>
                <span>Verifikasi</span>
            </a>
            <a href="{{ route('admin.polis.index') }}" class="nav-item">
                <span class="ico">&#127973;</span>
                <span>Poli</span>
            </a>
            <a href="{{ route('admin.dokters.index') }}" class="nav-item">
                <span class="ico">&#129658;</span>
                <span>Dokter</span>
            </a>
            <a href="{{ route('admin.antreans.index') }}" class="nav-item">
                <span class="ico">&#128203;</span>
                <span>Antrean</span>
            </a>
        </nav>
    </div>

    <script>
        document.getElementById('adminSearch')?.addEventListener('input', function (e) {
            const q = e.target.value.toLowerCase().trim();
            document.querySelectorAll('.searchable-item').forEach(el => {
                const match = el.innerText.toLowerCase().includes(q);
                el.style.display = match ? '' : 'none';
            });
        });
    </script>
</body>
</html>
