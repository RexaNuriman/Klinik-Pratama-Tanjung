<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Pasien - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .card { max-width: 540px; margin: 16px auto; background: #fff; border-radius: 24px; padding: 26px; box-shadow: 0 8px 24px rgba(15, 58, 110, 0.08); }
        .form-group { margin-bottom: 13px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        input, select { width: 100%; padding: 10px 13px; border-radius: 12px; border: 1px solid #d4e3f5; background: #f7fbff; font-size: 14px; }
        .btn { padding: 10px 16px; border-radius: 12px; border: none; font-weight: 600; cursor: pointer; text-decoration: none; font-size: 14px; }
        .btn-primary { background: #1d76e8; color: #fff; }
        .btn-secondary { background: #e6f1fe; color: #1d76e8; }
    </style>
</head>
<body>
    <div class="card">
        <h1 style="margin:0 0 16px; font-size:20px;">Tambah Data Pasien</h1>
        @if ($errors->any())
            <div style="background:#ffe9e9; color:#b42318; padding:10px 12px; border-radius:10px; font-size:13px; margin-bottom:14px;">
                @foreach ($errors->all() as $error) <div>{{ $error }}</div> @endforeach
            </div>
        @endif
        <form method="POST" action="{{ route('admin.pasiens.store') }}">
            @csrf
            <div class="form-group"><label>Nama Lengkap</label><input type="text" name="name" value="{{ old('name') }}" required></div>
            <div class="form-group"><label>NIK (16 Digit)</label><input type="text" name="nik" value="{{ old('nik') }}" maxlength="16" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="email" value="{{ old('email') }}" required></div>
            <div class="form-group"><label>Nomor Telepon</label><input type="text" name="phone" value="{{ old('phone') }}"></div>
            <div class="form-group">
                <label>Jenis Kelamin</label>
                <select name="gender">
                    <option value="">-- Pilih --</option>
                    <option value="Laki-laki" {{ old('gender') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="Perempuan" {{ old('gender') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                </select>
            </div>
            <div class="form-group"><label>Tanggal Lahir</label><input type="date" name="birth_date" value="{{ old('birth_date') }}"></div>
            <div class="form-group"><label>Kata Sandi Awal</label><input type="password" name="password" required></div>
            <div style="display:flex; gap:10px; margin-top:16px;">
                <button type="submit" class="btn btn-primary">Simpan Pasien</button>
                <a href="{{ route('admin.pasiens.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
