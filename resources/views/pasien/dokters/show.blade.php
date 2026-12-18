<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Dokter &amp; Antrean - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; }
        body {
            margin: 0;
            background: #eef4fa;
            color: #102a43;
            padding: 18px 16px 40px;
        }
        .phone-shell {
            max-width: 420px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 28px;
            padding: 22px 20px 26px;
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
            margin-bottom: 6px;
        }
        .page-title {
            margin: 2px 0 16px;
            font-size: 24px;
            font-weight: 800;
            color: #14365d;
            letter-spacing: -0.3px;
        }
        .doctor-hero {
            background: #e8f1fc;
            border-radius: 20px;
            padding: 14px;
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }
        .doctor-photo {
            width: 76px;
            height: 92px;
            border-radius: 14px;
            background: #ffffff;
            color: #0d7cf2;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 4px;
            flex-shrink: 0;
            box-shadow: 0 4px 12px rgba(20, 54, 93, 0.06);
        }
        .doctor-photo .ico {
            font-size: 26px;
            line-height: 1;
        }
        .doctor-photo .tag {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 0.4px;
        }
        .doctor-name {
            margin: 0 0 6px;
            font-size: 18px;
            font-weight: 800;
            color: #14365d;
            line-height: 1.25;
        }
        .spec-pill {
            display: inline-block;
            background: #d2e4fa;
            color: #1d5fa7;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 999px;
            margin-bottom: 8px;
        }
        .clinic-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 11px;
            font-weight: 600;
            color: #627d98;
        }
        .section-label {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 14px;
            font-weight: 800;
            color: #14365d;
            margin: 0 0 10px;
        }
        .day-list {
            display: flex;
            flex-wrap: wrap;
            gap: 7px;
            margin-bottom: 12px;
        }
        .day-chip {
            border: none;
            background: #e9f2fc;
            color: #5b7896;
            font-size: 11px;
            font-weight: 700;
            padding: 6px 11px;
            border-radius: 999px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .day-chip.active {
            background: #0d7cf2;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(13, 124, 242, 0.25);
        }
        .slot-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 18px;
        }
        .slot-btn {
            min-width: 84px;
            padding: 8px 14px;
            border-radius: 12px;
            border: 1px solid #d5e0ec;
            background: #ffffff;
            color: #486581;
            font-size: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .slot-btn.active {
            background: #0d7cf2;
            border-color: #0d7cf2;
            color: #ffffff;
            box-shadow: 0 5px 14px rgba(13, 124, 242, 0.26);
        }
        .about-card {
            background: #e8f1fc;
            border-radius: 20px;
            padding: 16px;
            margin-bottom: 16px;
        }
        .about-text {
            margin: 0;
            font-size: 12px;
            line-height: 1.55;
            color: #486581;
        }
        .queue-detail-card {
            background: #f2f7fc;
            border: 1px solid #dce9f7;
            border-radius: 20px;
            padding: 15px;
            margin-bottom: 16px;
        }
        .queue-summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 8px;
            margin-bottom: 12px;
        }
        .queue-mini-box {
            background: #ffffff;
            border-radius: 14px;
            padding: 10px 12px;
        }
        .queue-mini-label {
            font-size: 10px;
            font-weight: 700;
            color: #627d98;
        }
        .queue-mini-val {
            font-size: 15px;
            font-weight: 800;
            color: #14365d;
            margin-top: 2px;
        }
        .my-queue-banner {
            background: #0d7cf2;
            color: #ffffff;
            border-radius: 14px;
            padding: 11px 13px;
            margin-bottom: 10px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
        }
        .my-queue-link {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
            text-decoration: none;
            font-size: 11px;
            font-weight: 700;
            padding: 5px 10px;
            border-radius: 9px;
            white-space: nowrap;
        }
        .queue-item-row {
            background: #ffffff;
            border-radius: 13px;
            padding: 9px 12px;
            margin-bottom: 7px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 8px;
            font-size: 12px;
        }
        .queue-code-tag {
            background: #dcebfa;
            color: #0d7cf2;
            font-weight: 800;
            padding: 4px 9px;
            border-radius: 9px;
            font-size: 11px;
        }
        .queue-status-tag {
            font-size: 10px;
            font-weight: 700;
            padding: 3px 8px;
            border-radius: 999px;
            background: #e9f8ee;
            color: #15803d;
        }
        .queue-status-tag.waiting {
            background: #dbeafe;
            color: #1d4ed8;
        }
        .btn-book {
            display: block;
            width: 100%;
            text-align: center;
            text-decoration: none;
            background: #0d7cf2;
            color: #ffffff;
            font-size: 13px;
            font-weight: 700;
            padding: 12px 16px;
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(13, 124, 242, 0.25);
        }
        .doctor-switcher {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            margin-top: 20px;
        }
        .switch-arrow {
            width: 28px;
            height: 28px;
            border-radius: 8px;
            background: transparent;
            color: #94a3b8;
            text-decoration: none;
            font-size: 16px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .switch-arrow:hover {
            color: #14365d;
            background: #f1f5f9;
        }
        .switch-arrow.disabled {
            opacity: 0.35;
            pointer-events: none;
        }
        .switch-num {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: #e2e8f0;
            color: #334155;
            text-decoration: none;
            font-size: 12px;
            font-weight: 800;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.15s ease;
        }
        .switch-num.active {
            background: #0d7cf2;
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(13, 124, 242, 0.28);
        }
    </style>
</head>
<body>
    @php
        $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $activeDay = $dokter->visit_date ? ucfirst($dokter->visit_date->locale('id')->translatedFormat('l')) : 'Selasa';
        if (! in_array($activeDay, $days, true)) {
            $activeDay = 'Selasa';
        }

        $rawSessions = array_values(array_filter(array_map('trim', explode(',', (string) ($dokter->session_times ?? '')))));
        $slots = ! empty($rawSessions) ? $rawSessions : ['08.00', '09.00', '10.00', '13.00', '14.00'];
        $defaultSlot = $slots[0];
        $poliName = $dokter->poli->name ?? 'Dokter Umum';
        $aboutText = $dokter->about
            ?? ($dokter->name . ' adalah ' . strtolower($dokter->specialist ?? $poliName) . ' yang berpengalaman dalam memberikan pelayanan kesehatan secara profesional dan ramah. Beliau berkomitmen untuk memberikan pelayanan terbaik untuk seluruh pasien.');

        $navItems = isset($dokterList) && $dokterList->count() > 0
            ? $dokterList->values()
            : collect([$dokter]);

        $currentIndex = $navItems->search(fn ($item) => (string) $item->id === (string) $dokter->id);
        if ($currentIndex === false) {
            $currentIndex = 0;
        }

        $prevDoctor = $currentIndex > 0 ? $navItems->get($currentIndex - 1) : null;
        $nextDoctor = $currentIndex < ($navItems->count() - 1) ? $navItems->get($currentIndex + 1) : null;

        $allQueueDoctor = $antreanDokter ?? collect();
        $waitingQueueDoctor = $antreanMenungguDokter ?? collect();
    @endphp

    <div class="phone-shell">
        <a href="{{ route('pasien.dashboard') }}" class="back-btn" title="Kembali ke Dashboard">&larr;</a>

        <h1 class="page-title">Detail Dokter</h1>

        <div class="doctor-hero">
            <div class="doctor-photo">
                <span class="ico">&#129658;</span>
                <span class="tag">DOKTER</span>
            </div>
            <div>
                <h2 class="doctor-name">{{ $dokter->name }}</h2>
                <span class="spec-pill">{{ $dokter->specialist ?? $poliName }}</span>
                <div class="clinic-row">
                    <span>&#127973;</span>
                    <span>Klinik Pratama Tanjung &bull; {{ $poliName }}</span>
                </div>
            </div>
        </div>

        <h3 class="section-label">
            <span>&#128197;</span>
            <span>Jadwal Praktik</span>
        </h3>

        <div class="day-list" id="dayList">
            @foreach ($days as $day)
                <button type="button" class="day-chip {{ $day === $activeDay ? 'active' : '' }}" data-day="{{ $day }}">
                    {{ $day }}
                </button>
            @endforeach
        </div>

        <div class="slot-grid" id="slotGrid">
            @foreach ($slots as $idx => $slot)
                <button type="button" class="slot-btn {{ $idx === 0 ? 'active' : '' }}" data-slot="{{ $slot }}">
                    {{ $slot }}
                </button>
            @endforeach
        </div>

        <div class="about-card">
            <h3 class="section-label" style="margin-bottom:8px;">
                <span style="width:18px; height:18px; border-radius:50%; background:#102a43; color:#ffffff; font-size:11px; display:inline-flex; align-items:center; justify-content:center;">i</span>
                <span>Tentang Dokter</span>
            </h3>
            <p class="about-text">{{ $aboutText }}</p>
        </div>

        <div class="queue-detail-card">
            <h3 class="section-label" style="margin-bottom:10px;">
                <span>&#128203;</span>
                <span>Detail Antrean {{ $dokter->name }}</span>
            </h3>

            <div class="queue-summary-grid">
                <div class="queue-mini-box">
                    <div class="queue-mini-label">Antrean Menunggu</div>
                    <div class="queue-mini-val">{{ $waitingQueueDoctor->count() }} Pasien</div>
                </div>
                <div class="queue-mini-box">
                    <div class="queue-mini-label">Total Antrean Dokter</div>
                    <div class="queue-mini-val">{{ $allQueueDoctor->count() }} Terdaftar</div>
                </div>
            </div>

            @if (isset($antreanSayaDokter) && $antreanSayaDokter)
                <div class="my-queue-banner">
                    <div>
                        <div style="font-size:10px; opacity:0.9;">Antrean Kamu di Dokter Ini</div>
                        <div style="font-size:15px; font-weight:800;">
                            {{ $antreanSayaDokter->queue_code }} &bull; {{ $antreanSayaDokter->session_time }}
                        </div>
                    </div>
                    <a href="{{ route('pasien.antreans.show', $antreanSayaDokter->id) }}" class="my-queue-link">
                        Lihat Detail
                    </a>
                </div>
            @endif

            @forelse ($allQueueDoctor->take(4) as $q)
                @php $isWaiting = in_array($q->status, ['scheduled', 'waiting'], true); @endphp
                <div class="queue-item-row">
                    <div>
                        <span class="queue-code-tag">{{ $q->queue_code }}</span>
                        <span style="margin-left:6px; font-weight:700; color:#102a43;">
                            {{ $q->session_time }}
                        </span>
                        <div style="font-size:10px; color:#627d98; margin-top:3px;">
                            {{ optional($q->visit_date)->format('d M Y') ?? '-' }}
                        </div>
                    </div>
                    <span class="queue-status-tag {{ $isWaiting ? 'waiting' : '' }}">
                        {{ $isWaiting ? 'Menunggu' : 'Selesai' }}
                    </span>
                </div>
            @empty
                <div style="font-size:12px; color:#627d98; text-align:center; padding:6px 0;">
                    Belum ada antrean terdaftar untuk dokter ini.
                </div>
            @endforelse
        </div>

        <a
            id="bookNowBtn"
            href="{{ route('pasien.antreans.create', ['poli_id' => $dokter->poli_id, 'dokter_id' => $dokter->id, 'session_time' => $defaultSlot]) }}"
            class="btn-book"
        >
            Booking Jadwal (<span id="selectedSlotText">{{ $defaultSlot }}</span>)
        </a>

        <div class="doctor-switcher" aria-label="Ganti Detail Dokter">
            <a
                href="{{ $prevDoctor ? route('pasien.dokters.show', $prevDoctor->id) : '#' }}"
                class="switch-arrow {{ $prevDoctor ? '' : 'disabled' }}"
                title="Dokter Sebelumnya"
            >&lsaquo;</a>

            @foreach ($navItems as $idx => $item)
                <a
                    href="{{ route('pasien.dokters.show', $item->id) }}"
                    class="switch-num {{ (string) $item->id === (string) $dokter->id ? 'active' : '' }}"
                    title="{{ $item->name }}"
                >{{ $idx + 1 }}</a>
            @endforeach

            <a
                href="{{ $nextDoctor ? route('pasien.dokters.show', $nextDoctor->id) : '#' }}"
                class="switch-arrow {{ $nextDoctor ? '' : 'disabled' }}"
                title="Dokter Berikutnya"
            >&rsaquo;</a>
        </div>
    </div>

    <script>
        const baseBookingUrl = "{{ route('pasien.antreans.create', ['poli_id' => $dokter->poli_id, 'dokter_id' => $dokter->id]) }}";
        const bookBtn = document.getElementById('bookNowBtn');
        const slotText = document.getElementById('selectedSlotText');

        document.querySelectorAll('#dayList .day-chip').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#dayList .day-chip').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');
            });
        });

        document.querySelectorAll('#slotGrid .slot-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                document.querySelectorAll('#slotGrid .slot-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const chosen = btn.dataset.slot;
                slotText.textContent = chosen;
                const joiner = baseBookingUrl.includes('?') ? '&' : '?';
                bookBtn.href = `${baseBookingUrl}${joiner}session_time=${encodeURIComponent(chosen)}`;
            });
        });
    </script>
</body>
</html>
