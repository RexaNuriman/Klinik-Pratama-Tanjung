<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola & Verifikasi Pasien - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .container { max-width: 1120px; margin: 0 auto; }
        .topbar {
            display: flex; justify-content: space-between; align-items: center;
            background: #fff; padding: 18px 24px; border-radius: 20px;
            box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06); margin-bottom: 20px; flex-wrap: wrap; gap: 12px;
        }
        .card { background: #fff; border-radius: 20px; padding: 22px; box-shadow: 0 6px 20px rgba(15, 58, 110, 0.06); }
        .btn { display: inline-block; padding: 8px 13px; border-radius: 10px; text-decoration: none; font-size: 12px; font-weight: 600; border: none; cursor: pointer; }
        .btn-primary { background: #1d76e8; color: #fff; }
        .btn-secondary { background: #e6f1fe; color: #1d76e8; }
        .btn-success { background: #dcfce7; color: #166534; }
        .btn-danger { background: #fee2e2; color: #b91c1c; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 12px; border-bottom: 1px solid #edf3fa; font-size: 13px; vertical-align: top; }
        th { color: #5b718a; font-size: 11px; text-transform: uppercase; }
        .badge { padding: 4px 9px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
        .badge-pending { background: #fef3c7; color: #b45309; }
        .badge-verified { background: #dcfce7; color: #166534; }
        .badge-rejected { background: #fee2e2; color: #b91c1c; }
        input[type="text"] { padding: 7px 10px; border-radius: 8px; border: 1px solid #cbd5e1; font-size: 12px; }
        .alert-success { background: #e7f8ee; color: #166534; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 14px; }
        .alert-error { background: #ffe9e9; color: #b42318; padding: 12px 16px; border-radius: 12px; margin-bottom: 16px; font-size: 13px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="topbar">
            <div>
                <h1 style="margin:0; font-size:20px;">Kelola & Verifikasi Data Pasien</h1>
                <small style="color:#5b718a;">Portal Petugas Klinik Pratama Tanjung</small>
            </div>
            <div style="display:flex; gap:8px; flex-wrap:wrap;">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Dashboard</a>
                <a href="{{ route('admin.polis.index') }}" class="btn btn-secondary">Kelola Poli</a>
                <a href="{{ route('admin.dokters.index') }}" class="btn btn-secondary">Kelola Dokter</a>
                <a href="{{ route('admin.antreans.index') }}" class="btn btn-secondary">Kelola Antrean</a>
                <a href="{{ route('admin.pasiens.create') }}" class="btn btn-primary">+ Tambah Pasien</a>
            </div>
        </div>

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

        <div class="card">
            <form method="GET" action="{{ route('admin.pasiens.index') }}" style="display:flex; gap:8px; margin-bottom:16px; flex-wrap:wrap;">
                <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIK, atau email...">
                <select name="status" style="padding:7px 10px; border-radius:8px; border:1px solid #cbd5e1; font-size:12px;">
                    <option value="">Semua Status</option>
                    <option value="pending" {{ $status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                    <option value="verified" {{ $status === 'verified' ? 'selected' : '' }}>Terverifikasi</option>
                    <option value="rejected" {{ $status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                </select>
                <button type="submit" class="btn btn-secondary">Filter</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Pasien</th>
                        <th>NIK & Kontak</th>
                        <th>Status</th>
                        <th>Verifikasi & Catatan Perbaikan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pasiens as $pasien)
                        <tr>
                            <td>
                                <strong>{{ $pasien->name }}</strong>
                                <div style="font-size:12px; color:#5b718a;">{{ $pasien->gender ?? '-' }} &bull; {{ optional($pasien->birth_date)->format('d/m/Y') ?? '-' }}</div>
                            </td>
                            <td>
                                <div>NIK: <strong>{{ $pasien->nik ?? '-' }}</strong></div>
                                <div style="font-size:12px; color:#5b718a;">{{ $pasien->email }} &bull; {{ $pasien->phone ?? '-' }}</div>
                            </td>
                            <td>
                                @if ($pasien->verification_status === 'verified')
                                    <span class="badge badge-verified">Terverifikasi</span>
                                @elseif ($pasien->verification_status === 'rejected')
                                    <span class="badge badge-rejected">Ditolak</span>
                                @else
                                    <span class="badge badge-pending">Menunggu</span>
                                @endif

                                @if ($pasien->verification_note)
                                    <div style="font-size:11px; color:#b91c1c; margin-top:4px;">Catatan: {{ $pasien->verification_note }}</div>
                                @endif
                            </td>
                            <td>
                                <form method="POST" action="{{ route('admin.pasiens.verify', $pasien) }}" style="display:flex; flex-direction:column; gap:6px; margin:0;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="text" name="verification_note" placeholder="Catatan perbaikan (wajib jika ditolak)...">
                                    <div style="display:flex; gap:6px;">
                                        <button type="submit" name="decision" value="verified" class="btn btn-success">Verifikasi</button>
                                        <button type="submit" name="decision" value="rejected" class="btn btn-danger">Tolak Data</button>
                                    </div>
                                </form>
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:6px;">
                                    <a href="{{ route('admin.pasiens.edit', $pasien) }}" class="btn btn-secondary">Edit</a>
                                    <form method="POST" action="{{ route('admin.pasiens.destroy', $pasien) }}" onsubmit="return confirm('Hapus data pasien {{ $pasien->name }}?')" style="margin:0;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" style="text-align:center; padding:24px; color:#5b718a;">Belum ada data pasien.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
