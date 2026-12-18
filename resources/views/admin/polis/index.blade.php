<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Poli - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .container { max-width: 960px; margin: 0 auto; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 18px 24px; border-radius: 20px;
            box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06); margin-bottom: 20px;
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
        .search-form { display: flex; gap: 8px; }
        input[type="text"] {
            padding: 10px 14px; border-radius: 12px; border: 1px solid #d4e3f5;
            background: #f7fbff; font-size: 14px; min-width: 240px;
        }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 13px 12px; border-bottom: 1px solid #edf3fa; font-size: 14px; }
        th { color: #5b718a; font-size: 12px; text-transform: uppercase; }
        .badge {
            display: inline-block; padding: 4px 10px; border-radius: 999px;
            background: #e6f1fe; color: #1d76e8; font-weight: 700; font-size: 12px;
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
                <h1>Kelola Poli & Layanan</h1>
                <small style="color:#5b718a;">Portal Petugas Klinik Pratama Tanjung</small>
            </div>
            <div class="nav-links">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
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
                <form method="GET" action="{{ route('admin.polis.index') }}" class="search-form">
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau kode poli...">
                    <button type="submit" class="btn btn-secondary">Cari</button>
                    @if ($search)
                        <a href="{{ route('admin.polis.index') }}" class="btn btn-secondary">Reset</a>
                    @endif
                </form>
                <a href="{{ route('admin.polis.create') }}" class="btn btn-primary">+ Tambah Poli</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Poli</th>
                        <th>Deskripsi Layanan</th>
                        <th>Dokter</th>
                        <th>Antrean</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($polis as $poli)
                        <tr>
                            <td><span class="badge">{{ $poli->code }}</span></td>
                            <td><strong>{{ $poli->name }}</strong></td>
                            <td>{{ $poli->description ?? '-' }}</td>
                            <td>{{ $poli->dokters_count }} Dokter</td>
                            <td>{{ $poli->antreans_count }} Antrean</td>
                            <td>
                                <div class="actions">
                                    <a href="{{ route('admin.polis.edit', $poli) }}" class="btn btn-warning">Edit</a>
                                    <form method="POST" action="{{ route('admin.polis.destroy', $poli) }}" onsubmit="return confirm('Yakin ingin menghapus {{ $poli->name }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; color:#5b718a; padding:24px;">Belum ada data poli.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
