<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - Klinik Pratama Tanjung</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
    <style>
        .crud-wrapper { width: 100%; max-width: 860px; background: #ffffff; border-radius: 24px; padding: 24px; box-shadow: 0 14px 32px rgba(15, 44, 89, 0.12); }
        .crud-top { display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 18px; }
        .crud-actions { display: flex; align-items: center; gap: 8px; }
        .search-form { display: flex; gap: 8px; margin-bottom: 16px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 13px; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e2e8f0; text-align: left; }
        th { background: #f1f5f9; color: #0d2b5c; }
        .badge-ok { background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .badge-no { background: #fef3c7; color: #92400e; padding: 3px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; }
        .btn-sm { padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; text-decoration: none; border: none; cursor: pointer; display: inline-block; }
        .btn-add { background: #0077e6; color: #fff; }
        .btn-edit { background: #e0f2fe; color: #0369a1; }
        .btn-del { background: #fee2e2; color: #b91c1c; }
        .btn-out { background: #f1f5f9; color: #334155; }
    </style>
</head>
<body class="auth-body">
    <div class="crud-wrapper">
        <div class="crud-top">
            <div>
                <h1 class="auth-header-title">Manajemen User</h1>
                <p class="auth-header-subtitle">Klinik Pratama Tanjung &bull; Login sebagai: <strong>{{ auth()->user()->name }}</strong></p>
            </div>
            <div class="crud-actions">
                <a href="{{ route('users.create') }}" class="btn-sm btn-add">+ Tambah User</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-sm btn-out">Logout</button>
                </form>
            </div>
        </div>

        @if (session('success'))
            <div class="alert-box alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert-box alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('users.index') }}" method="GET" class="search-form">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, atau no. telepon..." class="auth-input" style="padding-left: 14px;">
            <button type="submit" class="btn-sm btn-add">Cari</button>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Telepon</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $index => $user)
                        <tr>
                            <td>{{ $users->firstItem() + $index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone ?? '-' }}</td>
                            <td>
                                @if ($user->email_verified_at)
                                    <span class="badge-ok">Terverifikasi</span>
                                @else
                                    <span class="badge-no">Belum Verifikasi</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('users.edit', $user) }}" class="btn-sm btn-edit">Edit</a>
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="delete-user-form" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-sm btn-del">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 14px;">
            {{ $users->links() }}
        </div>
    </div>

    <script src="{{ asset('js/auth.js') }}"></script>
</body>
</html>