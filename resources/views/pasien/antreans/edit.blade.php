<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ubah Antrean {{ $antrean->queue_code }} - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #eef6ff; color: #0f294a; padding: 24px; }
        .card { max-width: 480px; margin: 16px auto; background: #fff; border-radius: 24px; padding: 26px; box-shadow: 0 8px 24px rgba(15, 58, 110, 0.08); }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 11px 14px; border-radius: 12px; border: 1px solid #d4e3f5; background: #f7fbff; font-size: 14px; }
        .btn { padding: 11px 18px; border-radius: 12px; border: none; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #1d76e8; color: #fff; }
        .btn-secondary { background: #e6f1fe; color: #1d76e8; }
    </style>
</head>
<body>
    <div class="card">
        <h1 style="margin:0 0 4px;">Ubah Antrean {{ $antrean->queue_code }}</h1>
        <p style="margin:0 0 18px; color:#5b718a; font-size:13px;">Perbarui jadwal atau catatan keluhan kunjungan Anda</p>

        @if ($errors->any())
            <div style="background:#ffe9e9; color:#b42318; padding:10px 14px; border-radius:12px; font-size:13px; margin-bottom:14px;">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('pasien.antreans.update', $antrean) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="poli_id">Poli / Layanan</label>
                <select id="poli_id" name="poli_id" required>
                    @foreach ($polis as $poli)
                        <option value="{{ $poli->id }}" {{ (string) old('poli_id', $antrean->poli_id) === (string) $poli->id ? 'selected' : '' }}>
                            {{ $poli->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="dokter_id">Dokter</label>
                <select id="dokter_id" name="dokter_id">
                    <option value="">-- Dokter Tersedia di Poli --</option>
                    @foreach ($dokters as $dokter)
                        <option value="{{ $dokter->id }}" {{ (string) old('dokter_id', $antrean->dokter_id) === (string) $dokter->id ? 'selected' : '' }}>
                            {{ $dokter->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="visit_date">Tanggal Kunjungan</label>
                <input id="visit_date" type="date" name="visit_date" value="{{ old('visit_date', optional($antrean->visit_date)->toDateString()) }}" min="{{ now()->toDateString() }}" required>
            </div>
            <div class="form-group">
                <label for="session_time">Sesi / Jam</label>
                <input id="session_time" type="text" name="session_time" value="{{ old('session_time', $antrean->session_time) }}" required>
            </div>
            <div class="form-group">
                <label for="complaint">Keluhan</label>
                <textarea id="complaint" name="complaint" rows="3">{{ old('complaint', $antrean->complaint) }}</textarea>
            </div>
            <div style="display:flex; gap:10px;">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('pasien.antreans.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
