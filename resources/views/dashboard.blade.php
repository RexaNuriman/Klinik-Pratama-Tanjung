<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard - Klinik Pratama Tanjung</title>
    <style>svg { max-width: 28px; max-height: 28px; }</style>
    @php
        $cssPath = public_path('css/dashboard.css');
        $jsPath  = public_path('js/dashboard.js');
        $cssVer  = file_exists($cssPath) ? filemtime($cssPath) : time();
        $jsVer   = file_exists($jsPath) ? filemtime($jsPath) : time();

        $currentUser = $user ?? auth()->user();
        $fullName    = (string) (data_get($currentUser, 'name') ?: 'Saint');
        $firstName   = trim((string) explode(' ', trim($fullName))[0]) ?: 'Saint';

        $notifItems = collect($notifications ?? [])->values();
        $unreadCount = isset($unreadNotifications)
            ? max(0, (int) $unreadNotifications)
            : $notifItems->filter(function ($n) {
                $isRead = (bool) (data_get($n, 'read') ?? data_get($n, 'is_read') ?? false);
                return ! $isRead;
            })->count();
        $hasUnread = $notifItems->isNotEmpty() && $unreadCount > 0;

        $queueData = is_object($activeQueue ?? null) ? (array) $activeQueue : ($activeQueue ?? null);
        $hasActiveQueue = !empty($queueData) && !empty(data_get($queueData, 'number'));

        $doctorItems = collect($doctors ?? [])->values();
        $statTotalPasien   = data_get($stats ?? [], 'total_pasien', 19);
        $statDokterAktif   = data_get($stats ?? [], 'dokter_aktif', $doctorItems->count());
        $statJadwalHariIni = data_get($stats ?? [], 'jadwal_hari_ini', 14);
    @endphp
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v={{ $cssVer }}">
</head>
<body class="figma-dash-body">
    <div class="figma-dash-stage">
        <div class="figma-dash-grid" style="grid-template-columns: minmax(0, 410px); justify-content: center;">
            <div>
                <main class="dash-phone">
                    <header class="dash-top">
                        <div>
                            <h1 class="dash-greet">Halo, {{ $firstName }}.</h1>
                            <p class="dash-greet-sub">Klinik Pratama Tanjung</p>
                        </div>

                        <div class="dash-notif-wrap">
                            <button
                                id="notifBtn"
                                class="dash-notif-btn"
                                type="button"
                                aria-label="{{ $hasUnread ? 'Notifikasi, ada ' . $unreadCount . ' pesan baru' : 'Notifikasi' }}"
                                aria-expanded="false"
                                data-unread="{{ $unreadCount }}"
                            >
                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                    <path d="M12 22a2.5 2.5 0 0 0 2.45-2h-4.9A2.5 2.5 0 0 0 12 22zm7-6V11a7 7 0 0 0-14 0v5l-2 2v1h18v-1l-2-2z"/>
                                </svg>
                                @if ($hasUnread)
                                    <span id="notifDot" class="dash-notif-dot" aria-hidden="true"></span>
                                @endif
                            </button>

                            <div id="notifPanel" class="dash-notif-panel" hidden>
                                <div class="dash-notif-panel__head">
                                    <strong>Notifikasi</strong>
                                    <button id="markReadBtn" type="button" class="dash-notif-panel__btn">Tandai dibaca</button>
                                </div>
                                @if ($notifItems->isNotEmpty())
                                    <ul class="dash-notif-panel__list">
                                        @foreach ($notifItems as $notif)
                                            @php
                                                $isUnreadItem = ! (bool) (data_get($notif, 'read') ?? data_get($notif, 'is_read') ?? false);
                                            @endphp
                                            <li class="dash-notif-panel__item {{ $isUnreadItem ? 'is-unread' : '' }}">
                                                <span>{{ data_get($notif, 'title', 'Info Klinik') }}</span>
                                                <small>{{ data_get($notif, 'time', 'Baru saja') }}</small>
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
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M15.5 14h-.79l-.28-.27A6.47 6.47 0 0 0 16 9.5 6.5 6.5 0 1 0 9.5 16c1.61 0 3.09-.59 4.23-1.57l.27.28v.79l5 4.99L20.49 19l-4.99-5zm-6 0C7.01 14 5 11.99 5 9.5S7.01 5 9.5 5 14 7.01 14 9.5 11.99 14 9.5 14z"/>
                        </svg>
                        <input id="doctorSearch" type="text" placeholder="Cari poli, dokter, atau layanan.." autocomplete="off">
                    </div>

                    @if ($hasActiveQueue)
                        <section class="dash-queue dash-queue--active" aria-label="Antrean Aktif">
                            <div class="dash-queue-head">
                                <span class="dash-queue-pill">ANTREAN AKTIF</span>
                                <span class="dash-queue-poli">{{ data_get($queueData, 'poli', 'Poli Umum') }}</span>
                            </div>
                            <div class="dash-queue-body">
                                <div>
                                    <div class="dash-queue-num">No. {{ data_get($queueData, 'number') }}</div>
                                    <p class="dash-queue-est">Estimasi dipanggil: {{ data_get($queueData, 'estimate', 'Sesi Pagi - 10:00 WIB') }}</p>
                                </div>
                                <a href="{{ data_get($queueData, 'detail_url', route('cek-antrean')) }}" class="dash-queue-detail">Detail Tiket</a>
                            </div>
                        </section>
                    @else
                        <section class="dash-queue dash-queue--empty" aria-label="Belum Ada Antrean Aktif">
                            <div class="dash-empty-ic" aria-hidden="true">
                                <svg viewBox="0 0 24 24">
                                    <path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/>
                                </svg>
                            </div>
                            <h2 class="dash-empty-title">Belum Ada Antrean Aktif</h2>
                            <p class="dash-empty-desc">Kamu belum mendaftar konsultasi dokter hari ini.</p>
                            <a href="{{ route('bookings') }}" class="dash-empty-cta">+ Daftar Konsultasi Sekarang</a>
                        </section>
                    @endif

                    <section class="dash-polis" aria-label="Filter Poli">
                        <button type="button" class="dash-poli" data-poli="umum">
                            <div class="dash-poli-box dash-poli-box--blue">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4.8 2.3A.3.3 0 1 0 5 2H4a2 2 0 0 0-2 2v5a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6V4a2 2 0 0 0-2-2h-1a.2.2 0 1 0 .3.3"/>
                                    <path d="M8 15v1a6 6 0 0 0 6 6v0a6 6 0 0 0 6-6v-4"/>
                                    <circle cx="20" cy="10" r="2"/>
                                </svg>
                            </div>
                            <span>Poli Umum</span>
                        </button>
                        <button type="button" class="dash-poli" data-poli="gigi">
                            <div class="dash-poli-box dash-poli-box--green">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M7 3.5c-2.2 0-3.5 1.8-3.5 4.2 0 2.4 1.1 3.9 1.8 6.1.6 2 .7 4.7 1.2 6.7h1.9l1.2-4.8c.2-.6 1.2-.6 1.4 0l1.2 4.8h1.9c.5-2 .6-4.7 1.2-6.7.7-2.2 1.8-3.7 1.8-6.1 0-2.4-1.3-4.2-3.5-4.2-1.6 0-2.7.9-4.4.9s-2.8-.9-4.4-.9z"/>
                                </svg>
                            </div>
                            <span>Poli Gigi</span>
                        </button>
                        <button type="button" class="dash-poli" data-poli="kia">
                            <div class="dash-poli-box dash-poli-box--pink">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <circle cx="9.5" cy="6.5" r="2.5"/>
                                    <path d="M5.5 20v-2.5a4 4 0 0 1 4-4h1a4 4 0 0 1 4 4V20"/>
                                    <circle cx="17.5" cy="12.5" r="2"/>
                                    <path d="M15.5 20v-1.5a2 2 0 0 1 2-2h.5a2 2 0 0 1 2 2V20"/>
                                </svg>
                            </div>
                            <span>KIA</span>
                        </button>
                        <button type="button" class="dash-poli" data-poli="lab">
                            <div class="dash-poli-box dash-poli-box--purple">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 3h6"/>
                                    <path d="M10 3v6.2l-5.4 8.8A1.5 1.5 0 0 0 5.9 20h12.2a1.5 1.5 0 0 0 1.3-2.3L14 9.2V3"/>
                                    <path d="M7.5 15h9"/>
                                </svg>
                            </div>
                            <span>Laborat</span>
                        </button>
                    </section>

                    <section class="dash-stats" aria-label="Ringkasan Klinik">
                        <div class="dash-stat dash-stat--blue">
                            <div class="dash-stat-ic dash-stat-ic--blue">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm0 2c-3.3 0-8 1.5-8 4.5V21h16v-2.5c0-3-4.7-4.5-8-4.5z"/></svg>
                            </div>
                            <p class="dash-stat-lbl">Total Pasien</p>
                            <p class="dash-stat-val">{{ $statTotalPasien }}</p>
                        </div>
                        <div class="dash-stat dash-stat--green">
                            <div class="dash-stat-ic dash-stat-ic--green">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4zm-6 8v-1c0-2.2 3.6-3.5 6-3.5s6 1.3 6 3.5v1H6z"/></svg>
                            </div>
                            <p class="dash-stat-lbl">Dokter Aktif</p>
                            <p class="dash-stat-val">{{ $statDokterAktif }}</p>
                        </div>
                        <div class="dash-stat dash-stat--sky">
                            <div class="dash-stat-ic dash-stat-ic--sky">
                                <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg>
                            </div>
                            <p class="dash-stat-lbl">Jadwal Hari Ini</p>
                            <p class="dash-stat-val">{{ $statJadwalHariIni }}</p>
                        </div>
                    </section>

                    <section class="dash-sched" aria-label="Jadwal Dokter Hari Ini">
                        <div class="dash-sched-head">
                            <h2 id="doctorSectionTitle">Jadwal Dokter Hari Ini</h2>
                            <div class="dash-sched-actions">
                                <button type="button" id="resetPoliBtn" class="dash-reset-poli" hidden>Semua Poli</button>
                                <a href="{{ route('explore') }}" class="dash-see-all">Lihat Semua &rsaquo;</a>
                            </div>
                        </div>

                        <div class="dash-doctors" id="doctorList">
                            @forelse ($doctorItems as $doctor)
                                @php
                                    $docName     = (string) data_get($doctor, 'name', 'Dokter');
                                    $docRole     = (string) data_get($doctor, 'role', 'Poli Umum');
                                    $docSchedule = (string) data_get($doctor, 'schedule', 'Hari ini');
                                    $docStatus   = (string) data_get($doctor, 'status', 'Aktif');
                                    $roleLower   = strtolower($docRole);

                                    $poliKey = strtolower((string) (data_get($doctor, 'poli') ?: (
                                        str_contains($roleLower, 'gigi') ? 'gigi'
                                        : (str_contains($roleLower, 'kia') || str_contains($roleLower, 'bidan') || str_contains($roleLower, 'kandungan') ? 'kia'
                                        : (str_contains($roleLower, 'lab') || str_contains($roleLower, 'analis') ? 'lab' : 'umum'))
                                    )));

                                    $color = (string) (data_get($doctor, 'color') ?: match ($poliKey) {
                                        'gigi'  => 'green',
                                        'kia'   => 'pink',
                                        'lab'   => 'purple',
                                        default => 'blue',
                                    });

                                    $bookingUrl = data_get($doctor, 'booking_url') ?: route('bookings', [
                                        'dokter' => $docName,
                                        'poli'   => $poliKey,
                                    ]);
                                @endphp
                                <a href="{{ $bookingUrl }}"
                                   class="dash-doc"
                                   data-poli="{{ $poliKey }}"
                                   data-search="{{ strtolower($docName . ' ' . $docRole . ' ' . $docSchedule . ' ' . $poliKey) }}">
                                    <div class="dash-doc-ava dash-doc-ava--{{ $color }}" aria-hidden="true">
                                        <svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 11a3.5 3.5 0 1 0-3.5-3.5A3.5 3.5 0 0 0 12 11zm-5.5 9v-1.2c0-2 3.3-3.3 5.5-3.3s5.5 1.3 5.5 3.3V20H6.5z"/></svg>
                                    </div>
                                    <div class="dash-doc-body">
                                        <div class="dash-doc-top">
                                            <h3>{{ $docName }}</h3>
                                            <span class="dash-doc-badge">{{ $docStatus }}</span>
                                        </div>
                                        <p class="dash-doc-role">{{ $docRole }}</p>
                                        <p class="dash-doc-meta">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                                <circle cx="12" cy="12" r="9"/>
                                                <path d="M12 7v5l3 2" stroke-linecap="round"/>
                                            </svg>
                                            <span>{{ $docSchedule }}</span>
                                        </p>
                                    </div>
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

        <nav id="bottomNav" class="dash-nav" aria-label="Navigasi Utama">
            <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M12 3 3 10v11h6v-6h6v6h6V10l-9-7z"/></svg><span>Home</span></a>
            <a href="{{ route('explore') }}" class="{{ request()->routeIs('explore') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M12 2C8.1 2 5 5.1 5 9c0 5.3 7 13 7 13s7-7.7 7-13c0-3.9-3.1-7-7-7zm0 9.5A2.5 2.5 0 1 1 14.5 9 2.5 2.5 0 0 1 12 11.5z"/></svg><span>Explore</span></a>
            <a href="{{ route('bookings') }}" class="{{ request()->routeIs('bookings', 'cek-antrean') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M19 4h-1V2h-2v2H8V2H6v2H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm0 16H5V10h14v10z"/></svg><span>Bookings</span></a>
            <a href="{{ route('riwayat') }}" class="{{ request()->routeIs('riwayat') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm2 16H8v-2h8v2zm0-4H8v-2h8v2zm-3-5V3.5L18.5 9H13z"/></svg><span>Riwayat</span></a>
            <a href="{{ route('profile') }}" class="{{ request()->routeIs('profile') ? 'is-active' : '' }}"><svg viewBox="0 0 24 24"><path d="M12 12a4.5 4.5 0 1 0-4.5-4.5A4.5 4.5 0 0 0 12 12zm0 2.25c-3 0-9 1.5-9 4.5V21h18v-2.25c0-3-6-4.5-9-4.5z"/></svg><span>Profile</span></a>
        </nav>
    </div>

    <script src="{{ asset('js/dashboard.js') }}?v={{ $jsVer }}"></script>
</body>
</html>