<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat &amp; Cek Antrean - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body {
            margin: 0;
            background: #eef4fa;
            color: #102a43;
            padding: 16px 16px 110px;
        }
        .phone-shell {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 20px 18px 130px;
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
            font-weight: 900;
            margin-bottom: 4px;
        }
        .page-title {
            margin: 2px 0 12px;
            font-size: 24px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.3px;
        }
        .page-sub {
            margin: -6px 0 14px;
            font-size: 12px;
            line-height: 1.45;
            color: #7b8d9e;
        }
        .pill-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }
        .filter-pill {
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 700;
            background: #eef5fc;
            color: #486581;
            border: none;
            cursor: pointer;
            display: inline-block;
        }
        .filter-pill.active {
            background: #0d7cf2;
            color: #ffffff;
        }
        .history-card {
            border-radius: 18px;
            padding: 13px 14px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: inherit;
        }
        .history-card.done {
            background: #e9f8ee;
        }
        .history-card.scheduled {
            background: #e6f1fc;
        }
        .code-sq {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 800;
            flex-shrink: 0;
        }
        .code-sq.done {
            background: #c7ecd4;
            color: #15803d;
        }
        .code-sq.scheduled {
            background: #c9e1fa;
            color: #1d76e8;
        }
        .status-chip {
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 700;
            display: inline-block;
            white-space: nowrap;
        }
        .status-chip.done {
            background: #bce6cb;
            color: #15803d;
        }
        .status-chip.scheduled {
            background: #93c5fd;
            color: #1e3a8a;
        }
        .cek-section {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px dashed #dce6f2;
        }
        .search-input-wrap {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #d5e0ec;
            border-radius: 14px;
            padding: 9px 14px;
            margin-bottom: 12px;
            background: #ffffff;
        }
        .search-input-wrap input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 12px;
            color: #102a43;
            background: transparent;
        }
        .cek-card {
            background: #eef5fc;
            border-radius: 18px;
            padding: 13px 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .cek-code {
            background: #d7e7f8;
            color: #1d76e8;
            font-size: 17px;
            font-weight: 800;
            padding: 11px 14px;
            border-radius: 14px;
            flex-shrink: 0;
        }
        .waiting-pill {
            display: inline-block;
            margin-top: 5px;
            background: #d3e5fa;
            color: #1d76e8;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 11px;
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
            background: #0d7cf2;
            border-radius: 26px 26px 28px 28px;
            padding: 10px 14px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 10px 24px rgba(13, 124, 242, 0.34);
        }
        .nav-item {
            color: rgba(255, 255, 255, 0.85);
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
            font-weight: 700;
        }
        .nav-item span.ico {
            font-size: 16px;
            line-height: 1;
        }
    </style>
</head>
<body>
    @php
        $activeStatus = $statusFilter ?? 'all';
    @endphp

    <div class="phone-shell">
        <a href="{{ route('pasien.dashboard') }}" class="back-btn" title="Kembali">&larr;</a>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <h1 class="page-title">Riwayat Antrean</h1>

        <div class="pill-row">
            <a href="{{ route('pasien.antreans.index', ['status' => 'all']) }}" class="filter-pill {{ $activeStatus === 'all' ? 'active' : '' }}">Semua</a>
            <a href="{{ route('pasien.antreans.index', ['status' => 'completed']) }}" class="filter-pill {{ $activeStatus === 'completed' ? 'active' : '' }}">selesai</a>
            <a href="{{ route('pasien.antreans.index', ['status' => 'scheduled']) }}" class="filter-pill {{ $activeStatus === 'scheduled' ? 'active' : '' }}">dijadwalkan</a>
        </div>

        @forelse ($riwayatAntreans as $item)
            @php $isDone = $item->status === 'completed'; @endphp
            <a href="{{ route('pasien.antreans.show', $item->id) }}" class="history-card {{ $isDone ? 'done' : 'scheduled' }}">
                <div style="display:flex; align-items:center; gap:12px;">
                    <div class="code-sq {{ $isDone ? 'done' : 'scheduled' }}">{{ $item->queue_code }}</div>
                    <div>
                        <div style="font-size:13px; font-weight:800; color:#102a43;">
                            {{ $item->dokter->name ?? ($item->poli->name ?? 'Layanan Klinik') }}
                        </div>
                        <div style="font-size:10px; color:#627d98; margin-top:2px;">
                            {{ optional($item->visit_date)->format('d M Y') ?? '-' }} &bull; {{ $item->session_time }}
                        </div>
                    </div>
                </div>
                <span class="status-chip {{ $isDone ? 'done' : 'scheduled' }}">
                    {{ $isDone ? 'selesai' : 'dijadwalkan' }}
                </span>
            </a>
        @empty
            <p style="font-size:12px; color:#7b8d9e;">Belum ada riwayat antrean.</p>
        @endforelse

        <div class="cek-section">
            <h2 class="page-title" style="font-size:22px;">Cek Antrean</h2>
            <p class="page-sub">Lihat nomor antrean pasien yang sedang menunggu di setiap poli.</p>

            <form method="GET" action="{{ route('pasien.antreans.index') }}">
                <div class="search-input-wrap">
                    <span style="color:#8fa1b3; font-size:13px;">&#128269;</span>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama pasien atau antrean.">
                </div>
                <div class="pill-row">
                    <a href="{{ route('pasien.antreans.index') }}" class="filter-pill {{ empty($poliFilter) ? 'active' : '' }}">Semua</a>
                    @foreach (($polis ?? collect())->take(3) as $p)
                        <a href="{{ route('pasien.antreans.index', ['poli_id' => $p->id]) }}" class="filter-pill {{ (string) $poliFilter === (string) $p->id ? 'active' : '' }}">
                            {{ $p->name }}
                        </a>
                    @endforeach
                </div>
            </form>

            @forelse ($antreanAktifPoli as $aktif)
                <div class="cek-card">
                    <div class="cek-code">{{ $aktif->queue_code }}</div>
                    <div>
                        <div style="font-size:13px; font-weight:800; color:#102a43;">{{ $aktif->poli->name ?? '-' }}</div>
                        <span class="waiting-pill">Menunggu</span>
                    </div>
                </div>
            @empty
                <p style="font-size:12px; color:#7b8d9e; margin:0;">Tidak ada antrean menunggu saat ini.</p>
            @endforelse
        </div>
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
            <a href="{{ route('pasien.antreans.create') }}" class="nav-item">
                <span class="ico">&#128197;</span>
                <span>Bookings</span>
            </a>
            <a href="{{ route('pasien.antreans.index') }}" class="nav-item active">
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
