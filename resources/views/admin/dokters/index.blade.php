<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dokter & Jadwal - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .container { max-width: 1060px; margin: 0 auto; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 18px 24px; border-radius: 20px;
            box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06); margin-bottom: 20px; flex-wrap: wrap; gap: 12px;
        }
        .topbar h1 { margin: 0; font-size: 20px; }
        .nav-links { display: flex; gap: 10px; align-items: center; }
        .btn {
            display: inline-block; padding: 10px 16px; border-radius: 12px;
            text-decoration: none; font-size: 13px; font-weight: 600; border: none; cursor: pointer;
        }
        .btn-primary { background: #1d76e8; color: #fff; }
        .btn-secondary { background: #e6f1fe; color: #1d76e8; }
        .btn-warning { background: #fef3c7; color: #b45309; padding: 7px 12px; }
        .btn-danger { background: #fee2e2; color: #b91c1c; padding: 7px 12px; }
        .card {
            background: #fff; border-radius: 20px; padding: 22px;
            box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06);
        }
        .toolbar { display: flex; justify-content: space-between; gap: 12px; margin-bottom: 18px; flex-wrap: wrap; }
        .filter-form { display: flex; gap: 8px; flex-wrap: wrap; }
        input[type="text"], select {
            padding: 10px 14px; border-radius: 12px; border: 1px solid #d4e3f5;
            background: #f7fbff; font-size: 14px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 13px 12px; border-bottom: 1px solid #edf3fa; font-size: 14px; vertical-align: top; }
        th { color: #5b718a; font-size: 12px; text-transform: uppercase; }
        .badge {
            display: inline-block; padding: 4px 10px; border-radius: 999px;
            background: #e6f1fe; color: #1d76e8; font-weight: 600; font-size: 12px;
        }
        .slot-chip {
            display: inline-block; background: #f2f7fd; border: 1px solid #d4e3f5;
            border-radius: 8px; padding: 2px 7px; font-size: 11px; margin: 2px 2px 0 0; color: #1e3a5f;
        }
        .alert-success {
            background: #e7f8ee; color: #166534; padding: 12px 16px;
            border-radius: 12px; margin-bottom: 16px; font-size: 14px;
        }
        .actions { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1>Kelola Dokter & Jadwal Praktik</h1>
                <small style="color:#5b718a;">Portal Petugas Klinik Pratama Tanjung</small>
            </div>
            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                <a href="{{ route('admin.polis.index') }}" class="btn btn-secondary">Kelola Poli</a>
                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="btn btn-danger">Keluar</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div class="card">
            <div class="toolbar">
                <form method="GET" action="{{ route('admin.dokters.index') }}" class="filter-form">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau spesialis...">
                    <select name="poli_id">
                        <option value="">Semua Poli</option>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" {{ (string) $poliId === (string) $poli->id ? 'selected' : '' }}>
                                {{ $poli->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-secondary">Filter</button>
                    @if ($search || $poliId)
                        <a href="{{ route('admin.dokters.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </form>
                <a href="{{ route('admin.dokters.create') }}" class="btn btn-primary">+ Tambah Dokter</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Dokter</th>
                        <th>Poli</th>
                        <th>Spesialis</th>
                        <th>Hari Praktik</th>
                        <th>Sesi / Jam</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($dokters as $dokter)
                        <tr>
                            <td><strong>{{ $dokter->name }}</strong></td>
                            <td><span class="badge">{{ $dokter->poli->name ?? '-' }}</span></td>
                            <td>{{ $dokter->specialist }}</td>
                            <td>
                                @foreach (explode(',', (string) $dokter->schedule_days) as $day)
                                    @if (trim($day) !== '')
                                        <span class="slot-chip">{{ trim($day) }}</span>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                @foreach (explode(',', (string) $dokter->session_times) as $time)
                                    @if (trim($time) !== '')
                                        <span class="slot-chip">{{ trim($time) }}</span>
                                    @endif
                                @endforeach
                            </td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.dokters.edit', $dokter) }}" class="btn btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('admin.dokters.destroy', $dokter) }}" onsubmit="return confirm('Yakin ingin menghapus {{ $dokter->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#5b718a; padding:24px;">Belum ada data dokter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
