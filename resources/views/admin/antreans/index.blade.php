<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Antrean - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .container { max-width: 1060px; margin: 0 auto; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 18px 24px; border-radius: 20px;
            box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06); margin-bottom: 20px; flex-wrap: wrap; gap: 12px;
        }
        .card { background: #fff; border-radius: 20px; padding: 22px; box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06); }
        .btn { display: inline-block; padding: 9px 14px; border-radius: 12px; text-decoration: none; font-size: 13px; font-weight: 600; border: none; cursor: pointer; }
        .btn-secondary { background: #e6f1fe; color: #1d76e8; }
        .btn-primary { background: #1d76e8; color: #fff; padding: 7px 12px; }
        .btn-danger { background: #fee2e2; color: #b91c1c; padding: 7px 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #edf3fa; font-size: 13px; }
        th { color: #5b718a; font-size: 11px; text-transform: uppercase; }
        select { padding: 6px 10px; border-radius: 9px; border: 1px solid #cbd5e1; font-size: 12px; }
        .alert-success { background: #e7f8ee; color: #166534; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1 style="margin:0; font-size:20px;">Kelola Antrean Pasien</h1>
                <small style="color:#5b718a;">Portal Petugas Klinik Pratama Tanjung</small>
            </div>
            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                <a href="{{ route('admin.polis.index') }}" class="btn btn-secondary">Kelola Poli</a>
                <a href="{{ route('admin.dokters.index') }}" class="btn btn-secondary">Kelola Dokter</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Pasien</th>
                        <th>Poli / Dokter</th>
                        <th>Tanggal & Sesi</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antreans as $antrean)
                        <tr>
                            <td><strong>{{ $antrean->queue_code }}</strong></td>
                            <td>{{ $antrean->user->name ?? '-' }}</td>
                            <td>
                                <div>{{ $antrean->poli->name ?? '-' }}</div>
                                <small style="color:#5b718a;">{{ $antrean->dokter->name ?? '-' }}</small>
                            </td>
                            <td>
                                <div>{{ optional($antrean->visit_date)->format('d M Y') }}</div>
                                <small style="color:#5b718a;">{{ $antrean->session_time }}</small>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.antreans.status', $antrean) }}" style="display:flex; gap:6px; align-items:center; margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status">
                                        <option value="scheduled" {{ $antrean->status === 'scheduled' ? 'selected' : '' }}>Dijadwalkan</option>
                                        <option value="waiting" {{ $antrean->status === 'waiting' ? 'selected' : '' }}>Menunggu</option>
                                        <option value="completed" {{ $antrean->status === 'completed' ? 'selected' : '' }}>Selesai</option>
                                        <option value="cancelled" {{ $antrean->status === 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Simpan</button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.antreans.destroy', $antrean) }}" onsubmit="return confirm('Hapus antrean {{ $antrean->queue_code }}?')" style="margin:0;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:24px; color:#5b718a;">Belum ada antrean terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
