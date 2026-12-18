<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Antrian Booking</title>
</head>
<body>
    <h3>Daftar Antrian</h3>
    @forelse ($appointments ?? [] as $item)
        <p>#{{ $item->nomor_antrian ?? $item->id }} - {{ $item->nama_pasien }} ({{ $item->status }})</p>
    @empty
        <p>Belum ada antrian.</p>
    @endforelse
</body>
</html>