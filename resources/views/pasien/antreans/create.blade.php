<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Janji Temu - Klinik Pratama Tanjung</title>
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
            overflow: hidden;
            box-shadow: 0 14px 36px rgba(16, 42, 67, 0.08);
        }
        .dimmed-bg {
            position: relative;
            background: #eef5fc;
            padding: 18px 18px 24px;
            filter: brightness(0.62) saturate(0.85);
            pointer-events: none;
            user-select: none;
        }
        .dim-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
        }
        .dim-header h2 {
            margin: 0;
            font-size: 22px;
            font-weight: 800;
            color: #14365d;
        }
        .dim-header p {
            margin: 2px 0 0;
            font-size: 11px;
            color: #7b8d9e;
        }
        .dim-search {
            background: #ffffff;
            border: 1px solid #dce6f2;
            border-radius: 12px;
            padding: 8px 12px;
            font-size: 12px;
            color: #8fa1b3;
            margin-bottom: 12px;
        }
        .dim-banner {
            background: #e3eef9;
            border-radius: 16px;
            padding: 14px;
            text-align: center;
            font-size: 11px;
            color: #486581;
        }
        .sheet-card {
            position: relative;
            margin-top: -18px;
            background: #ffffff;
            border-radius: 24px 24px 0 0;
            padding: 20px 20px 24px;
        }
        .sheet-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            margin-bottom: 14px;
        }
        .sheet-title {
            margin: 0;
            font-size: 15px;
            font-weight: 800;
            color: #14365d;
        }
        .back-link {
            font-size: 11px;
            font-weight: 700;
            color: #1d76e8;
            text-decoration: none;
            white-space: nowrap;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #1e3a5f;
            margin-bottom: 5px;
        }
        .form-control {
            width: 100%;
            padding: 10px 13px;
            border-radius: 11px;
            border: 1px solid #e2e8f0;
            background: #eef2f6;
            font-size: 13px;
            color: #102a43;
            outline: none;
        }
        .form-control:focus {
            background: #f8fbff;
            border-color: #1d76e8;
        }
        textarea.form-control {
            resize: vertical;
            min-height: 68px;
        }
        .btn-submit-wrap {
            display: flex;
            justify-content: center;
            margin-top: 14px;
        }
        .btn-submit {
            width: 100%;
            max-width: 240px;
            padding: 11px 18px;
            border: none;
            border-radius: 12px;
            background: #0d7cf2;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 16px rgba(13, 124, 242, 0.25);
        }
        .alert-error {
            background: #ffe9e9;
            color: #b42318;
            padding: 9px 12px;
            border-radius: 11px;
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
        $firstName = \Illuminate\Support\Str::before(auth()->user()->name ?? 'Pasien', ' ');
    @endphp

    <div class="phone-shell">
        <div class="dimmed-bg">
            <div class="dim-header">
                <div>
                    <h2>Halo, {{ $firstName }}.</h2>
                    <p>Selamat datang di sistem informasi kesehatan.</p>
                </div>
                <span style="font-size:16px;">&#128276;</span>
            </div>
            <div class="dim-search">&#128269; Cari pasien, dokter, atau menu...</div>
            <div class="dim-banner">Pendaftaran Janji Temu Klinik Pratama Tanjung</div>
        </div>

        <div class="sheet-card">
            <div class="sheet-top">
                <h1 class="sheet-title">Pendaftaran Janji Temu-Klinik Tanjung</h1>
                <a href="{{ route('pasien.dashboard') }}" class="back-link">&larr; Dashboard</a>
            </div>

            @if ($errors->any())
                <div class="alert-error">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('pasien.antreans.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="poli_id">Pilih Poli / Layanan</label>
                    <select id="poli_id" class="form-control" name="poli_id" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" {{ (string) old('poli_id', $selectedPoliId) === (string) $poli->id ? 'selected' : '' }}>
                                {{ $poli->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="dokter_id">Pilih Dokter / Petugas</label>
                    <select id="dokter_id" class="form-control" name="dokter_id">
                        <option value="">-- Dokter Tersedia di Poli --</option>
                        @foreach ($dokters as $dokter)
                            <option value="{{ $dokter->id }}" {{ (string) old('dokter_id', $selectedDokterId) === (string) $dokter->id ? 'selected' : '' }}>
                                {{ $dokter->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="visit_date">Tanggal Kunjungan</label>
                    <input id="visit_date" class="form-control" type="date" name="visit_date" value="{{ old('visit_date', now()->toDateString()) }}" min="{{ now()->toDateString() }}" required>
                </div>

                <div class="form-group">
                    <label class="form-label" for="session_time">Pilih Sesi / Jam</label>
                    <select id="session_time" class="form-control" name="session_time" required>
                        @php
                            $sessions = [
                                'Sesi Pagi - 10.00 WIB',
                                'Sesi Pagi - 08.00 WIB',
                                'Sesi Siang - 13.00 WIB',
                                'Sesi Sore - 15.00 WIB',
                            ];
                        @endphp
                        @foreach ($sessions as $session)
                            <option value="{{ $session }}" {{ old('session_time') === $session ? 'selected' : '' }}>
                                {{ $session }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label" for="complaint">Keluhan / Catatan Medis (Opsional)</label>
                    <textarea id="complaint" class="form-control" name="complaint" rows="2" placeholder="Tuliskan keluhan atau jenis pemeriksaan..">{{ old('complaint') }}</textarea>
                </div>

                <div class="btn-submit-wrap">
                    <button type="submit" class="btn-submit">Daftar Sekarang</button>
                </div>
            </form>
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
