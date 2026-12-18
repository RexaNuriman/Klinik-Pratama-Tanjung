<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Poli - Klinik Pratama Tanjung</title>
    <style>
        * { box-sizing: border-box; font-family: system-ui, -apple-system, sans-serif; }
        body { margin: 0; background: #f2f7fd; color: #0f294a; padding: 24px; }
        .card {
            max-width: 540px; margin: 20px auto; background: #fff;
            border-radius: 24px; padding: 28px; box-shadow: 0 8px 24px rgba(15, 58, 110, 0.08);
        }
        h1 { margin: 0 0 6px; font-size: 22px; }
        p { margin: 0 0 20px; color: #5b718a; font-size: 13px; }
        .form-group { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        input, textarea {
            width: 100%; padding: 11px 14px; border-radius: 12px;
            border: 1px solid #d4e3f5; background: #f7fbff; font-size: 14px;
        }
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
        <h1>Edit Data Poli</h1>
        <p>Perbarui informasi {{ $poli->name }}</p>

        @if ($errors->any())
            <div class="alert-error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.polis.update', $poli) }}">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="code">Kode Antrean Poli</label>
                <input id="code" type="text" name="code" value="{{ old('code', $poli->code) }}" maxlength="10" required>
            </div>
            <div class="form-group">
                <label for="name">Nama Poli</label>
                <input id="name" type="text" name="name" value="{{ old('name', $poli->name) }}" required>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi Layanan</label>
                <textarea id="description" name="description" rows="3">{{ old('description', $poli->description) }}</textarea>
            </div>
            <div class="actions">
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="{{ route('admin.polis.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</body>
</html>
