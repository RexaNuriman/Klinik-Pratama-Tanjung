<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Dokter - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .card {
            max-width: 580px; margin: 20px auto; background: #fff;
            border-radius: 24px; padding: 28px; box-shadow: 0 8px 24px rgba(15, 58, 110, 0.08);
        }
        h1 { margin: 0 0 6px; font-size: 22px; }
        p { margin: 0 0 20px; color: #5b718a; font-size: 13px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input, select, textarea {
            width: 100%; padding: 11px 14px; border-radius: 12px;
            border: 1px solid #d4e3f5; background: #f7fbff; font-size: 14px;
        }
        small.hint { display: block; color: #6c84a0; font-size: 11px; margin-top: 4px; }
        .alert-error {
            background: #ffe9e9; color: #b42318; padding: 10px 14px;
            border-radius: 12px; font-size: 13px; margin-bottom: 16px;
        }
        .actions { display: flex; gap: 10px; margin-top: 18px; }
        .btn { padding: 11px 18px; border-radius: 12px; border: none; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #1d76e8; color: #fff; }
        .btn-secondary { background: #e6f1fe; color: #1d76e8; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Tambah Dokter & Jadwal</h1>
        <p>Tambahkan tenaga medis dan jadwal praktik Klinik Pratama Tanjung</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.dokters.store') }}">
            @csrf
            <div class="form-group">
                <label for="poli_id">Poli / Layanan</label>
                <select id="poli_id" name="poli_id" required>
                    <option value="">-- Pilih Poli --</option>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" {{ (string) old('poli_id') === (string) $poli->id ? 'selected' : '' }}>
                            {{ $poli->name }} ({{ $poli->code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="name">Nama Dokter</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Contoh: dr. Andi Wijaya" required>
            </div>
            <div class="form-group">
                <label for="specialist">Spesialisasi / Jabatan</label>
                <input id="specialist" type="text" name="specialist" value="{{ old('specialist') }}" placeholder="Contoh: Dokter Umum" required>
            </div>
            <div class="form-group">
                <label for="schedule_days">Hari Praktik</label>
                <input id="schedule_days" type="text" name="schedule_days" value="{{ old('schedule_days') }}" placeholder="Senin,Rabu,Jumat" required>
                <small class="hint">Pisahkan dengan koma, contoh: Senin,Selasa,Rabu,Kamis,Jumat</small>
            </div>
            <div class="form-group">
                <label for="session_times">Jam / Sesi Praktik</label>
                <input id="session_times" type="text" name="session_times" value="{{ old('session_times') }}" placeholder="08.00,09.00,10.00" required>
                <small class="hint">Pisahkan dengan koma, contoh: 08.00,09.00,10.00,13.00</small>
            </div>
            <div class="form-group">
                <label for="bio">Profil / Tentang Dokter</label>
                <textarea id="bio" name="bio" rows="3" placeholder="Ringkasan pengalaman atau informasi dokter...">{{ old('bio') }}</textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Dokter</button>
                <a href="{{ route('admin.dokters.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
