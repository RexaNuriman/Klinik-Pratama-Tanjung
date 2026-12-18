<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Klinik Pratama Tanjung</title>
    <style>svg { max-width: 28px; max-height: 28px; }</style>
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ file_exists(public_path('css/dashboard.css')) ? filemtime(public_path('css/dashboard.css')) : time() }}">
</head>
<body class="figma-dash-body">
    <div class="figma-dash-stage">
        <div class="figma-dash-grid" style="grid-template-columns: minmax(0, 410px); justify-content: center;">
            <div>
                <main class="dash-phone">
                    <header class="dash-top">
                        <div>
                            <h1 class="dash-greet">Halo, {{ $user->name ?? auth()->user()->name ?? 'Karin' }}.</h1>
                            <p class="dash-greet-sub">Selamat datang di sistem informasi kesehatan.</p>
                        </div>
                        <div class="dash-notif-wrap">
                            @php
                                $notifItems = $notifications ?? [];
                                $hasUnread = !empty($notifItems) && (($unreadNotifications ?? 0) > 0);
                            @endphp
                            <button id="notifBtn" class="dash-notif-btn" type="button" aria-label="Notifikasi" aria-expanded="false">
                                <svg viewBox="0 0 24 24"><path d="M12 22a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 22zm7-6V11a7 7 0 0 0-14 0v5l-2 2v1h18v-1l-2-2z"/></svg>
                                @if ($hasUnread)
                                    <span id="notifDot" class="dash-notif-dot"></span>
                                @endif
                            </button>
                            <div id="notifPanel" class="dash-notif-panel" hidden>
                                <div class="dash-notif-panel__head">
                                    <strong>Notifikasi</strong>
                                    <button id="markReadBtn" type="button" class="dash-notif-panel__btn">Tandai dibaca</button>
                                </div>
                                @if (!empty($notifItems))
                                    <ul class="dash-notif-panel__list">
                                        @foreach ($notifItems as $notif)
                                            <li class="dash-notif-panel__item">
                                                <span>{{ $notif['title'] ?? 'Info Klinik' }}</span>
                                                <small>{{ $notif['time'] ?? 'Baru saja' }}</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <div class="dash-notif-panel__empty">Belum ada notifikasi baru.</div>
                                @endif
                            </div>
                        </div>
                    </header>

                    <div class="dash-search">
                        <svg viewBox="0 0 24 24"><path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/></svg>
                        <input id="doctorSearch" type="text" placeholder="Cari pasien, dokter, atau menu." autocomplete="off">
                    </div>

                    @if (!empty($activeQueue))
                        <section class="dash-queue dash-queue--active">
                            <div class="dash-queue-head">
                                <span class="dash-queue-pill">Antrean Aktif</span>
                                <span>{{ $activeQueue['poli'] }}</span>
                            </div>
                            <div class="dash-queue-body">
                                <div>
                                    <div class="dash-queue-num">{{ $activeQueue['number'] }}</div>
                                    <p class="dash-queue-est">Estimasi Dipanggil: {{ $activeQueue['estimate'] }}</p>
                                </div>
                                <a href="{{ route('cek-antrean') }}" class="dash-queue-detail">Detail</a>
                            </div>
                        </section>
                    @else
                        <section class="dash-queue dash-queue--empty">
                            <div class="dash-empty-ic"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg></div>
                            <h2 class="dash-empty-title">Belum Ada Antrean Aktif</h2>
                            <p class="dash-empty-desc">Kamu belum mendaftar konsultasi dokter hari ini.</p>
                            <a href="{{ route('bookings') }}" class="dash-empty-cta">+ Daftar Konsultasi Sekarang</a>
                        </section>
                    @endif

                    <section class="dash-polis" aria-label="Filter Poli">
                        <button type="button" class="dash-poli" data-poli="umum">
                            <div class="dash-poli-box dash-poli-box--blue"><svg viewBox="0 0 24 24"><path d="M19 8v4a7 7 0 0 1-14 0V8h2v4a5 5 0 0 0 10 0V8h2zM8 3h2v3H8V3zm6 0h2v3h-2V3z"/></svg></div>
                            <span>poli umum</span>
                        </button>
                        <button type="button" class="dash-poli" data-poli="gigi">
                            <div class="dash-poli-box dash-poli-box--green"><svg viewBox="0 0 24 24"><path d="M7.5 3C5.2 3 3.5 4.8 3.5 7.2c0 2.5 1.3 4.2 2 6.4.7 2.2.8 5.2 1.2 7.4h2.1l.9-5.2c.1-.6.9-.6 1 0l.9 5.2h2.1c.4-2.2.5-5.2 1.2-7.4.7-2.2 2-3.9 2-6.4C20.5 4.8 18.8 3 16.5 3c-1.7 0-2.9.8-4.5.8S9.2 3 7.5 3z"/></svg></div>
                            <span>poli gigi</span>
                        </button>
                        <button type="button" class="dash-poli" data-poli="kia">
                            <div class="dash-poli-box dash-poli-box--pink"><svg viewBox="0 0 24 24"><circle cx="12" cy="5.5" r="2.5"/><path d="M8.5 10.5h7l-1 4.5 1.8 6h-2.5l-1.8-4.5-1.8 4.5H6.7l1.8-6-1-4.5z"/></svg></div>
                            <span>KIA</span>
                        </button>
                        <button type="button" class="dash-poli" data-poli="lab">
                            <div class="dash-poli-box dash-poli-box--purple"><svg viewBox="0 0 24 24"><path d="M9 3h6v2h-1v4.4l4.8 8.3A2 2 0 0 1 17.1 21H6.9a2 2 0 0 1-1.7-3.3L10 9.4V5H9V3z"/></svg></div>
                            <span>Laboratorium</span>
                        </button>
                    </section>

                    <section class="dash-stats">
                        <div class="dash-stat dash-stat--blue">
                            <div class="dash-stat-ic dash-stat-ic--blue"><svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-8 1.5-8 4.5V21h16v-2.5c0-3-4.7-4.5-8-4.5z"/></svg></div>
                            <p class="dash-stat-lbl">Total Pasien</p>
                            <p class="dash-stat-val">{{ $stats['total_pasien'] ?? 19 }}</p>
                        </div>
                        <div class="dash-stat dash-stat--green">
                            <div class="dash-stat-ic dash-stat-ic--green"><svg viewBox="0 0 24 24"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-6 8v-1c0-2.2 3.6-3.5 6-3.5s6 1.3 6 3.5v1H6z"/></svg></div>
                            <p class="dash-stat-lbl">Dokter Aktif</p>
                            <p class="dash-stat-val">{{ $stats['dokter_aktif'] ?? 4 }}</p>
                        </div>
                        <div class="dash-stat dash-stat--slate">
                            <div class="dash-stat-ic dash-stat-ic--slate"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg></div>
                            <p class="dash-stat-lbl">Jadwal Hari Ini</p>
                            <p class="dash-stat-val">{{ $stats['jadwal_hari_ini'] ?? 14 }}</p>
                        </div>
                    </section>

                    <section class="dash-sched">
                        <div class="dash-sched-head">
                            <h2 id="doctorSectionTitle">Jadwal Dokter Hari Ini</h2>
                            <button type="button" id="resetPoliBtn" class="dash-reset-poli" hidden>Semua Poli</button>
                        </div>
                        <div class="dash-doctors" id="doctorList">
                            @forelse ($doctors ?? [] as $doctor)
                                @php
                                    $color = $doctor['color'] ?? 'blue';
                                    $roleLower = strtolower($doctor['role'] ?? '');
                                    $poliKey = $doctor['poli'] ?? (
                                        str_contains($roleLower, 'gigi') ? 'gigi'
                                        : (str_contains($roleLower, 'kia') ? 'kia'
                                        : (str_contains($roleLower, 'lab') ? 'lab' : 'umum'))
                                    );
                                @endphp
                                <a href="{{ route('bookings') }}"
                                   class="dash-doc"
                                   data-poli="{{ $poliKey }}"
                                   data-search="{{ strtolower($doctor['name'] . ' ' . $doctor['role'] . ' ' . $doctor['schedule']) }}">
                                    <div class="dash-doc-ava dash-doc-ava--{{ $color }}"><svg viewBox="0 0 24 24"><path d="M12 11a3.5 3.5 0 1 0-3.5-3.5A3.5 3.5 0 0 0 12 11zm-5.5 9v-1.2c0-2 3.3-3.3 5.5-3.3s5.5 1.3 5.5 3.3V20H6.5z"/></svg></div>
                                    <div class="dash-doc-body">
                                        <div class="dash-doc-top">
                                            <h3>{{ $doctor['name'] }}</h3>
                                            <span class="dash-doc-badge">Confirmed</span>
                                        </div>
                                        <p class="dash-doc-role">{{ $doctor['role'] }}</p>
                                        <p class="dash-doc-meta">
                                            <svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg>
                                            <span>{{ $doctor['schedule'] }}</span>
                                        </p>
                                    </div>
                                    <span class="dash-doc-arr">&rsaquo;</span>
                                </a>
                            @empty
                                <div class="dash-doc">Belum ada jadwal dokter hari ini.</div>
                            @endforelse
                        </div>
                        <p id="searchEmptyState" class="dash-doc" hidden>Belum ada jadwal dokter untuk poli ini.</p>
                    </section>
                </main>
            </div>
        </div>

        <nav id="bottomNav" class="dash-nav">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M12 3 3 10v11h6v-6h6v6h6V10l-9-7z"/></svg><span>Home</span></a>
            <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.7 7-13c0-3.9-3.1-7-7-7zm0 9.5A2.5 2.5 0 1 1 14.5 9 2.5 2.5 0 0 1 12 11.5z"/></svg><span>Explore</span></a>
            <a href="{{ route('bookings') }}" class="{{ request()->routeIs('bookings', 'cek-antrean') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg><span>Bookings</span></a>
            <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg><span>Riwayat</span></a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12zm0 2.25c-3 0-9 1.5-9 4.5V21h18v-2.25c0-3-6-4.5-9-4.5z"/></svg><span>Profile</span></a>
        </nav>
    </div>
    <script src="{{ asset('js/dashboard.js') }}?v={{ file_exists(public_path('js/dashboard.js')) ? filemtime(public_path('js/dashboard.js')) : time() }}"></script>
</body>
</html>