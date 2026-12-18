<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile &amp; Keamanan - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body {
            margin: 0;
            background: #eef4fa;
            color: #102a43;
            padding: 16px 16px 0;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .phone-shell {
            width: 100%;
            max-width: 420px;
            flex: 1;
            background: #ffffff;
            border-radius: 28px 28px 0 0;
            padding: 22px 20px 88px;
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
            margin: 2px 0 6px;
            font-size: 24px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.3px;
        }
        .page-sub {
            margin: 0 0 16px;
            font-size: 12px;
            line-height: 1.45;
            color: #7b8d9e;
        }
        .user-banner {
            background: #edf4fc;
            border-radius: 18px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 16px;
        }
        .avatar-wrap {
            position: relative;
            width: 52px;
            height: 52px;
            border-radius: 50%;
            background: #102a43;
            color: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .avatar-cam {
            position: absolute;
            right: -2px;
            bottom: -2px;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: #0d7cf2;
            color: #ffffff;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }
        .user-name {
            font-size: 16px;
            font-weight: 800;
            color: #102a43;
        }
        .user-email {
            font-size: 12px;
            color: #7b8d9e;
            margin: 2px 0 6px;
            word-break: break-all;
        }
        .role-pill {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #d8e8fa;
            color: #1d76e8;
            font-size: 10px;
            font-weight: 700;
            padding: 3px 9px;
            border-radius: 7px;
        }
        .sec-hero {
            background: #e8f1fc;
            border-radius: 18px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 16px;
        }
        .sec-hero-circle {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: #ffffff;
            color: #0d7cf2;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(20, 54, 93, 0.06);
        }
        .menu-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
            background: #f0f6fc;
            border: none;
            border-radius: 16px;
            padding: 14px 16px;
            margin-bottom: 10px;
            text-align: left;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            transition: background 0.15s ease;
        }
        .menu-card:hover {
            background: #e5effa;
        }
        .menu-left {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .menu-ico {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            flex-shrink: 0;
        }
        .menu-title {
            font-size: 14px;
            font-weight: 700;
            color: #14365d;
        }
        .menu-sub {
            font-size: 11px;
            color: #7b8d9e;
            margin-top: 2px;
        }
        .logout-card {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            background: #f9e8e8;
            border: none;
            border-radius: 16px;
            padding: 14px 16px;
            margin-top: 10px;
            color: #102a43;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }
        .center-illustr {
            text-align: center;
            margin: 8px 0 18px;
        }
        .cloud-badge {
            position: relative;
            width: 88px;
            height: 62px;
            border-radius: 30px;
            background: #e6f0fc;
            color: #14365d;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
        }
        .cloud-badge .sub-pill {
            position: absolute;
            right: -3px;
            bottom: -3px;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: #0d7cf2;
            color: #ffffff;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 2px solid #ffffff;
        }
        .field-group {
            margin-bottom: 12px;
        }
        .field-label {
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 12px;
            font-weight: 700;
            color: #14365d;
            margin-bottom: 6px;
        }
        .input-box {
            display: flex;
            align-items: center;
            gap: 8px;
            border: 1px solid #d5e0ec;
            border-radius: 12px;
            padding: 10px 12px;
            background: #ffffff;
        }
        .input-box input {
            border: none;
            outline: none;
            width: 100%;
            font-size: 12px;
            color: #102a43;
            background: transparent;
        }
        .eye-btn {
            border: none;
            background: transparent;
            color: #627d98;
            cursor: pointer;
            font-size: 14px;
            padding: 0 2px;
        }
        .field-input, .field-select {
            width: 100%;
            padding: 11px 14px;
            border-radius: 12px;
            border: 1px solid #d5e0ec;
            background: #ffffff;
            font-size: 13px;
            color: #102a43;
            outline: none;
        }
        .rule-banner {
            background: #e8f1fc;
            border-radius: 14px;
            padding: 11px 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 11px;
            font-weight: 700;
            color: #14365d;
            margin: 14px 0;
        }
        .btn-save {
            width: 100%;
            padding: 13px 16px;
            border: none;
            border-radius: 14px;
            background: #0d7cf2;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 4px;
            box-shadow: 0 6px 16px rgba(13, 124, 242, 0.24);
        }
        .btn-outline-blue {
            width: 100%;
            padding: 12px 16px;
            border-radius: 14px;
            border: 1px solid #93c5fd;
            background: #ffffff;
            color: #0d7cf2;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-bottom: 10px;
        }
        .btn-soft-gray {
            width: 100%;
            padding: 12px 16px;
            border-radius: 14px;
            border: none;
            background: #d8dee6;
            color: #475569;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
        }
        .tfa-status-card {
            background: #eef5fc;
            border-radius: 16px;
            padding: 14px;
            margin-bottom: 14px;
        }
        .tfa-badge-on {
            background: #dcfce7;
            color: #15803d;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .tfa-badge-off {
            background: #fee2e2;
            color: #b91c1c;
            font-size: 11px;
            font-weight: 800;
            padding: 3px 10px;
            border-radius: 999px;
        }
        .method-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #f0f6fc;
            border: 1.5px solid transparent;
            border-radius: 16px;
            padding: 13px 14px;
            margin-bottom: 10px;
            cursor: pointer;
        }
        .method-card.active {
            border-color: #0d7cf2;
            background: #eaf3fd;
        }
        .device-card {
            background: #f0f6fc;
            border-radius: 16px;
            padding: 13px 14px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .device-ico {
            width: 36px;
            height: 36px;
            border-radius: 11px;
            background: #dcebfa;
            color: #14365d;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        .filter-pill {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 10px;
            background: #e8f1fc;
            color: #14365d;
            font-size: 11px;
            font-weight: 700;
            border: none;
            cursor: pointer;
            margin-bottom: 14px;
        }
        .timeline-wrap {
            position: relative;
            padding-left: 18px;
            border-left: 2px solid #93c5fd;
            margin-left: 6px;
        }
        .activity-card {
            position: relative;
            background: #f0f6fc;
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }
        .activity-card::before {
            content: "";
            position: absolute;
            left: -23px;
            top: 20px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: #0d7cf2;
        }
        .act-tag {
            background: #dcebfa;
            color: #1d5fa7;
            font-size: 10px;
            font-weight: 700;
            padding: 4px 8px;
            border-radius: 8px;
            white-space: nowrap;
        }
        .status-strip {
            background: #edf4fc;
            border-radius: 14px;
            padding: 10px 14px;
            font-size: 12px;
            margin-bottom: 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .reject-box {
            background: #fef2f2;
            color: #991b1b;
            border-radius: 14px;
            padding: 10px 14px;
            font-size: 12px;
            margin-bottom: 14px;
        }
        .alert-success {
            background: #e7f8ee;
            color: #166534;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }
        .alert-error {
            background: #ffe9e9;
            color: #b42318;
            padding: 10px 12px;
            border-radius: 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }
        .notif-card {
            background: #edf4fc;
            border-radius: 16px;
            padding: 12px 14px;
            margin-bottom: 10px;
            font-size: 12px;
        }
        .bottom-nav-wrap {
            position: fixed;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            justify-content: center;
            padding: 0;
            pointer-events: none;
            z-index: 40;
        }
        .bottom-nav {
            pointer-events: auto;
            width: 100%;
            max-width: 420px;
            background: #0d7cf2;
            border-radius: 22px 22px 0 0;
            padding: 10px 14px 12px;
            display: flex;
            justify-content: space-around;
            align-items: center;
            box-shadow: 0 -4px 18px rgba(13, 124, 242, 0.22);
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
        $allowedViews = ['menu', 'data-diri', 'notifikasi', 'keamanan', 'ubah-password', '2fa', 'perangkat', 'aktivitas'];
        $viewMode = request()->query('view', 'menu');
        if (! in_array($viewMode, $allowedViews, true)) {
            $viewMode = 'menu';
        }
        if ($errors->hasAny(['current_password', 'password'])) {
            $viewMode = 'ubah-password';
        } elseif ($errors->any()) {
            $viewMode = 'data-diri';
        }

        $backUrl = match ($viewMode) {
            'ubah-password', '2fa', 'perangkat', 'aktivitas' => route('pasien.profile.edit', ['view' => 'keamanan']),
            'data-diri', 'notifikasi', 'keamanan' => route('pasien.profile.edit'),
            default => route('pasien.dashboard'),
        };

        $pageTitle = match ($viewMode) {
            'data-diri' => 'Data Diri',
            'notifikasi' => 'Notifikasi',
            'keamanan' => 'Keamanan',
            'ubah-password' => 'Ubah Password',
            '2fa' => 'Verifikasi Dua Langkah',
            'perangkat' => 'Perangkat Tertaut',
            'aktivitas' => 'Aktivitas Akun',
            default => 'Profile',
        };
    @endphp

    <div class="phone-shell">
        <a href="{{ $backUrl }}" class="back-btn" title="Kembali">&larr;</a>
        <h1 class="page-title">{{ $pageTitle }}</h1>

        @if ($viewMode === 'ubah-password')
            <p class="page-sub">Pastikan password Anda kuat dan mudah diingat.</p>
        @elseif ($viewMode === '2fa')
            <p class="page-sub">Tambahkan lapisan keamanan untuk akun Anda.</p>
        @elseif ($viewMode === 'perangkat')
            <p class="page-sub">Kelola perangkat yang terhubung dengan akun Anda.</p>
        @elseif ($viewMode === 'aktivitas')
            <p class="page-sub">Pantau aktivitas terbaru pada akun Anda.</p>
        @endif

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (in_array($viewMode, ['menu', 'data-diri'], true))
            <div class="user-banner">
                <div class="avatar-wrap">
                    <span>&#128100;</span>
                    @if ($viewMode === 'data-diri')
                        <span class="avatar-cam">&#128247;</span>
                    @endif
                </div>
                <div>
                    <div class="user-name">{{ $user->name }}</div>
                    <div class="user-email">{{ $user->email }}</div>
                    <span class="role-pill">&#128100; Pasien</span>
                </div>
            </div>
        @endif

        @if ($viewMode === 'data-diri')
            <div class="status-strip">
                <span style="font-weight:600; color:#486581;">Status Verifikasi</span>
                <strong style="color:#0d7cf2;">{{ strtoupper($user->verification_status ?? 'pending') }}</strong>
            </div>

            @if (($user->verification_status ?? '') === 'rejected' && $user->verification_note)
                <div class="reject-box">
                    <strong>Catatan Perbaikan:</strong> {{ $user->verification_note }}
                </div>
            @endif

            <form method="POST" action="{{ route('pasien.profile.update') }}">
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label class="field-label" for="name"><span>&#128100; Nama Lengkap</span></label>
                    <input id="name" class="field-input" type="text" name="name" value="{{ old('name', $user->name) }}" placeholder="Masukan nama lengkap" required>
                </div>

                <div class="field-group">
                    <label class="field-label" for="nik"><span>&#128196; NIK (16 Digit)</span></label>
                    <input id="nik" class="field-input" type="text" name="nik" value="{{ old('nik', $user->nik) }}" maxlength="16" placeholder="Masukan 16 digit NIK" required>
                </div>

                <div class="field-group">
                    <label class="field-label" for="email"><span>&#9993; Email</span></label>
                    <input id="email" class="field-input" type="email" name="email" value="{{ old('email', $user->email) }}" placeholder="Masukan email" required>
                </div>

                <div class="field-group">
                    <label class="field-label" for="gender"><span>&#9893; Jenis Kelamin</span></label>
                    <select id="gender" class="field-select" name="gender">
                        <option value="">Pilih jenis kelamin</option>
                        <option value="Laki-laki" {{ old('gender', $user->gender) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('gender', $user->gender) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>

                <div class="field-group">
                    <label class="field-label" for="birth_date"><span>&#128197; Tanggal Lahir</span></label>
                    <input id="birth_date" class="field-input" type="date" name="birth_date" value="{{ old('birth_date', optional($user->birth_date)->toDateString()) }}">
                </div>

                <div class="field-group">
                    <label class="field-label" for="phone"><span>&#128222; Nomor Telepon</span></label>
                    <input id="phone" class="field-input" type="text" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="Masukan nomor telepon">
                </div>

                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </form>
        @elseif ($viewMode === 'notifikasi')
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
                <span style="font-size:12px; color:#627d98;">Informasi terbaru &amp; pengingat</span>
                @if (($notifications ?? collect())->where('is_read', false)->count() > 0)
                    <form method="POST" action="{{ route('pasien.notifications.read') }}" style="margin:0;">
                        @csrf
                        <button type="submit" style="border:none; background:#dcebfa; color:#0d7cf2; padding:6px 12px; border-radius:9px; font-size:11px; font-weight:700; cursor:pointer;">
                            Tandai Dibaca
                        </button>
                    </form>
                @endif
            </div>

            @forelse (($notifications ?? collect()) as $notif)
                <div class="notif-card">
                    <div style="font-weight:800; color:#102a43;">{{ $notif->title }}</div>
                    <div style="color:#486581; margin-top:4px; line-height:1.4;">{{ $notif->message }}</div>
                </div>
            @empty
                <p style="font-size:12px; color:#7b8d9e;">Belum ada notifikasi terbaru.</p>
            @endforelse
        @elseif ($viewMode === 'keamanan')
            <div class="sec-hero">
                <div class="sec-hero-circle">&#128737;</div>
                <div>
                    <div style="font-size:15px; font-weight:800; color:#14365d;">Keamanan Akun</div>
                    <div style="font-size:11px; color:#627d98; margin-top:2px; line-height:1.35;">Kelola keamanan akun Anda untuk pengalaman yang lebih aman.</div>
                </div>
            </div>

            <a href="{{ route('pasien.profile.edit', ['view' => 'ubah-password']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#14365d;">&#128274;</div>
                    <div>
                        <div class="menu-title">Ubah Password</div>
                        <div class="menu-sub">Ganti password akun anda secara berkala.</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>

            <a href="{{ route('pasien.profile.edit', ['view' => '2fa']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#14365d;">&#128241;</div>
                    <div>
                        <div class="menu-title">Verifikasi Dua Langkah</div>
                        <div class="menu-sub">Tambahkan lapisan keamanan ekstra.</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>

            <a href="{{ route('pasien.profile.edit', ['view' => 'perangkat']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#14365d;">&#128187;</div>
                    <div>
                        <div class="menu-title">Perangkat Terhubung</div>
                        <div class="menu-sub">Lihat perangkat yang login ke akun Anda.</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>

            <a href="{{ route('pasien.profile.edit', ['view' => 'aktivitas']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#14365d;">&#128737;</div>
                    <div>
                        <div class="menu-title">Aktivitas Akun</div>
                        <div class="menu-sub">Pantau aktivitas terbaru pada akun Anda.</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>
        @elseif ($viewMode === 'ubah-password')
            <div class="center-illustr">
                <div class="cloud-badge">&#128274;</div>
            </div>

            <form method="POST" action="{{ route('pasien.profile.password.update') }}">
                @csrf
                @method('PUT')

                <div class="field-group">
                    <label class="field-label" for="current_password">
                        <span>Password Saat Ini</span>
                        <span style="color:#94a3b8; letter-spacing:1px;">&bull;&bull;&bull;</span>
                    </label>
                    <div class="input-box">
                        <span style="color:#486581;">&#128274;</span>
                        <input id="current_password" type="password" name="current_password" placeholder="Masukan password lama" required>
                        <button type="button" class="eye-btn" onclick="togglePass('current_password')" title="Lihat/Sembunyikan">&#128065;</button>
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label" for="password"><span>Password Baru</span></label>
                    <div class="input-box">
                        <span style="color:#486581;">&#128274;</span>
                        <input id="password" type="password" name="password" placeholder="Masukan password baru" required>
                        <button type="button" class="eye-btn" onclick="togglePass('password')" title="Lihat/Sembunyikan">&#128065;</button>
                    </div>
                </div>

                <div class="field-group">
                    <label class="field-label" for="password_confirmation"><span>Konfirmasi Password</span></label>
                    <div class="input-box">
                        <span style="color:#486581;">&#128274;</span>
                        <input id="password_confirmation" type="password" name="password_confirmation" placeholder="Konfirmasi password baru" required>
                        <button type="button" class="eye-btn" onclick="togglePass('password_confirmation')" title="Lihat/Sembunyikan">&#128065;</button>
                    </div>
                </div>

                <div class="rule-banner">
                    <span style="color:#0d7cf2; font-size:18px;">&#128737;</span>
                    <span>Password minimal 8 karakter, mengandung huruf dan angka.</span>
                </div>

                <button type="submit" class="btn-save">Simpan Perubahan</button>
            </form>
        @elseif ($viewMode === '2fa')
            <div class="center-illustr">
                <div class="cloud-badge">&#128737;</div>
            </div>

            <div id="tfaFeedback" class="alert-success" style="display:none;"></div>

            <div class="tfa-status-card">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px;">
                    <strong style="font-size:14px; color:#14365d;">Status (<span id="activeMethodLabel">SMS</span>)</strong>
                    <span id="tfaBadge" class="tfa-badge-on">Aktif</span>
                </div>
                <div style="font-size:11px; color:#627d98; line-height:1.45;">
                    Kode verifikasi akan dikirim melalui SMS atau aplikasi autentikator saat Anda login.
                </div>
            </div>

            <div class="field-label" style="margin-bottom:8px;">
                <span>Mode Verifikasi</span>
                <span style="color:#94a3b8; letter-spacing:1px;">&bull;&bull;&bull;</span>
            </div>

            <div class="method-card active" data-method="SMS" onclick="selectMethod(this)">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#14365d;">&#128172;</div>
                    <div>
                        <div class="menu-title">SMS</div>
                        <div class="menu-sub">Terima kode melalui SMS</div>
                    </div>
                </div>
                <span class="radio-dot" style="color:#0d7cf2; font-size:16px;">&#9673;</span>
            </div>

            <div class="method-card" data-method="Aplikasi Autentikator" onclick="selectMethod(this)">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#14365d;">&#9635;</div>
                    <div>
                        <div class="menu-title">Aplikasi Autentikator</div>
                        <div class="menu-sub">Gunakan aplikasi seperti Google Authenticator</div>
                    </div>
                </div>
                <span class="radio-dot" style="color:#94a3b8; font-size:16px;">&#9675;</span>
            </div>

            <div style="margin-top:14px;">
                <button type="button" id="toggle2faBtn" class="btn-outline-blue" onclick="toggle2faStatus()">Nonaktifkan</button>
                <button type="button" class="btn-save" onclick="applyMethodChange()">Ubah Metode</button>
            </div>
        @elseif ($viewMode === 'perangkat')
            <div class="center-illustr">
                <div class="cloud-badge" style="width:124px;">&#128187;&#128241;</div>
            </div>

            <div class="device-card">
                <div class="device-ico">&#128241;</div>
                <div>
                    <div style="font-size:13px; font-weight:800; color:#14365d;">iPhone 15</div>
                    <div style="font-size:11px; color:#627d98;">Purwokerto, Indonesia</div>
                    <div style="font-size:10px; color:#0d7cf2; font-weight:700; margin-top:2px;">Aktif sekarang</div>
                </div>
            </div>

            <div class="device-card">
                <div class="device-ico">&#128187;</div>
                <div>
                    <div style="font-size:13px; font-weight:800; color:#14365d;">Windows 11</div>
                    <div style="font-size:11px; color:#627d98;">Purwokerto, Indonesia</div>
                    <div style="font-size:10px; color:#7b8d9e; margin-top:2px;">9 jam yang lalu</div>
                </div>
            </div>

            <div class="device-card">
                <div class="device-ico">&#128187;</div>
                <div>
                    <div style="font-size:13px; font-weight:800; color:#14365d;">MacBook Air</div>
                    <div style="font-size:11px; color:#627d98;">Jakarta, Indonesia</div>
                    <div style="font-size:10px; color:#7b8d9e; margin-top:2px;">3 hari yang lalu</div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-soft-gray">Keluar dari Semua Perangkat</button>
            </form>
        @elseif ($viewMode === 'aktivitas')
            <div class="center-illustr">
                <div class="cloud-badge">&#128737;<span class="sub-pill">&#128336;</span></div>
            </div>

            <button type="button" id="rangeFilterBtn" class="filter-pill" onclick="toggleRangeFilter()">
                7 Hari Terakhir &#9662;
            </button>

            <div class="timeline-wrap">
                <div class="activity-card">
                    <div>
                        <div style="font-size:13px; font-weight:800; color:#14365d;">Login Berhasil</div>
                        <div style="font-size:10px; color:#627d98; margin-top:2px;">24 Nov 2025 &bull; 14:32 &bull; Purwokerto, Indonesia</div>
                    </div>
                    <span class="act-tag">iPhone 15</span>
                </div>

                <div class="activity-card">
                    <div>
                        <div style="font-size:13px; font-weight:800; color:#14365d;">Ubah Password</div>
                        <div style="font-size:10px; color:#627d98; margin-top:2px;">24 Nov 2025 &bull; 19:20 &bull; Purwokerto, Indonesia</div>
                    </div>
                    <span class="act-tag">Windows 11</span>
                </div>

                <div class="activity-card activity-older">
                    <div>
                        <div style="font-size:13px; font-weight:800; color:#14365d;">Login Berhasil</div>
                        <div style="font-size:10px; color:#627d98; margin-top:2px;">20 Nov 2025 &bull; 10:23 &bull; Bandung, Indonesia</div>
                    </div>
                    <span class="act-tag">MacBook Air</span>
                </div>

                <div class="activity-card activity-older">
                    <div>
                        <div style="font-size:13px; font-weight:800; color:#14365d;">Pendaftaran Antrean</div>
                        <div style="font-size:10px; color:#627d98; margin-top:2px;">18 Nov 2025 &bull; 16:45 &bull; Klinik Pratama Tanjung</div>
                    </div>
                    <span class="act-tag">Web</span>
                </div>
            </div>
        @else
            <a href="{{ route('pasien.profile.edit', ['view' => 'data-diri']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#6d28d9;">&#128100;</div>
                    <div>
                        <div class="menu-title">Data Diri</div>
                        <div class="menu-sub">Lihat dan ubah informasi profile Anda</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>

            <a href="{{ route('pasien.profile.edit', ['view' => 'notifikasi']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#eab308;">&#128276;</div>
                    <div>
                        <div class="menu-title">Notifikasi</div>
                        <div class="menu-sub">Informasi terbaru dan pengingat</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>

            <a href="{{ route('pasien.profile.edit', ['view' => 'keamanan']) }}" class="menu-card">
                <div class="menu-left">
                    <div class="menu-ico" style="color:#1e293b;">&#128737;</div>
                    <div>
                        <div class="menu-title">Keamanan</div>
                        <div class="menu-sub">Ubah kata sandi &amp; keamanan akun Anda</div>
                    </div>
                </div>
                <span style="color:#8fa1b3; font-size:18px;">&rsaquo;</span>
            </a>

            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" class="logout-card">
                    <span style="color:#dc2626; font-size:18px;">&#8682;</span>
                    <span>Keluar</span>
                </button>
            </form>
        @endif
    </div>

    <div class="bottom-nav-wrap">
        <nav class="bottom-nav">
            <a href="{{ route('pasien.dashboard') }}" class="nav-item {{ request()->routeIs('pasien.dashboard') ? 'active' : '' }}">
                <span class="ico">&#127968;</span>
                <span>Home</span>
            </a>
            <a href="{{ route('pasien.polis.index') }}" class="nav-item {{ request()->routeIs('pasien.polis.*') ? 'active' : '' }}">
                <span class="ico">&#128205;</span>
                <span>Explore</span>
            </a>
            <a href="{{ route('pasien.antreans.create') }}" class="nav-item {{ request()->routeIs('pasien.antreans.create') ? 'active' : '' }}">
                <span class="ico">&#128197;</span>
                <span>Bookings</span>
            </a>
            <a href="{{ route('pasien.antreans.index') }}" class="nav-item {{ request()->routeIs('pasien.antreans.index') ? 'active' : '' }}">
                <span class="ico">&#128196;</span>
                <span>Riwayat</span>
            </a>
            <a href="{{ route('pasien.profile.edit') }}" class="nav-item {{ request()->routeIs('pasien.profile.*') ? 'active' : '' }}">
                <span class="ico">&#128100;</span>
                <span>Profile</span>
            </a>
        </nav>
    </div>

    <script>
        let selected2faMethod = 'SMS';

        function togglePass(id) {
            const el = document.getElementById(id);
            if (!el) return;
            el.type = el.type === 'password' ? 'text' : 'password';
        }

        function selectMethod(card) {
            document.querySelectorAll('.method-card').forEach(c => {
                c.classList.remove('active');
                const dot = c.querySelector('.radio-dot');
                if (dot) {
                    dot.innerHTML = '&#9675;';
                    dot.style.color = '#94a3b8';
                }
            });
            card.classList.add('active');
            selected2faMethod = card.dataset.method || 'SMS';
            const activeDot = card.querySelector('.radio-dot');
            if (activeDot) {
                activeDot.innerHTML = '&#9673;';
                activeDot.style.color = '#0d7cf2';
            }
        }

        function applyMethodChange() {
            const label = document.getElementById('activeMethodLabel');
            const fb = document.getElementById('tfaFeedback');
            if (label) label.textContent = selected2faMethod;
            if (fb) {
                fb.textContent = 'Metode verifikasi diubah ke: ' + selected2faMethod + '.';
                fb.style.display = 'block';
            }
        }

        let is2faOn = true;
        function toggle2faStatus() {
            is2faOn = !is2faOn;
            const badge = document.getElementById('tfaBadge');
            const btn = document.getElementById('toggle2faBtn');
            const fb = document.getElementById('tfaFeedback');
            if (!badge || !btn) return;
            if (is2faOn) {
                badge.textContent = 'Aktif';
                badge.className = 'tfa-badge-on';
                btn.textContent = 'Nonaktifkan';
                if (fb) {
                    fb.textContent = 'Verifikasi dua langkah diaktifkan.';
                    fb.style.display = 'block';
                }
            } else {
                badge.textContent = 'Nonaktif';
                badge.className = 'tfa-badge-off';
                btn.textContent = 'Aktifkan';
                if (fb) {
                    fb.textContent = 'Verifikasi dua langkah dinonaktifkan.';
                    fb.style.display = 'block';
                }
            }
        }

        let showAllActivity = false;
        function toggleRangeFilter() {
            showAllActivity = !showAllActivity;
            const btn = document.getElementById('rangeFilterBtn');
            document.querySelectorAll('.activity-older').forEach(item => {
                item.style.display = showAllActivity ? 'flex' : 'none';
            });
            if (btn) {
                btn.innerHTML = showAllActivity ? '30 Hari Terakhir &#9662;' : '7 Hari Terakhir &#9662;';
            }
        }
        if (document.getElementById('rangeFilterBtn')) {
            document.querySelectorAll('.activity-older').forEach(item => {
                item.style.display = 'none';
            });
        }
    </script>
</body>
</html>
