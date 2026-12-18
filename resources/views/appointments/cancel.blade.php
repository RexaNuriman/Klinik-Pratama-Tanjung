<div class="card">
    <h3>Pembatalan Booking</h3>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <p><strong>Kode / ID:</strong> #{{ $appointment->id }}</p>
    <p><strong>Status:</strong> {{ strtoupper($appointment->status) }}</p>

    @if ($appointment->status !== 'cancelled')
        <form action="{{ route('appointments.cancel', $appointment) }}" method="POST"
              onsubmit="return confirm('Yakin ingin membatalkan booking ini?');">
            @csrf

            <label for="cancellation_reason">Alasan Pembatalan</label>
            <select name="cancellation_reason" id="cancellation_reason" required>
                <option value="">-- Pilih Alasan --</option>
                <option value="Perubahan jadwal" @selected(old('cancellation_reason') === 'Perubahan jadwal')>Perubahan jadwal mendadak</option>
                <option value="Salah input data" @selected(old('cancellation_reason') === 'Salah input data')>Salah input tanggal/data</option>
                <option value="Keperluan lain" @selected(old('cancellation_reason') === 'Keperluan lain')>Ada keperluan lain</option>
            </select>
            @error('cancellation_reason')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <label for="cancellation_note">Catatan Tambahan (Opsional)</label>
            <textarea name="cancellation_note" id="cancellation_note" rows="3">{{ old('cancellation_note') }}</textarea>
            @error('cancellation_note')
                <div class="text-danger small">{{ $message }}</div>
            @enderror

            <button type="submit">Batalkan Booking</button>
        </form>
    @else
        <p><strong>Alasan:</strong> {{ $appointment->cancellation_reason ?? '-' }}</p>
        <p><strong>Dibatalkan pada:</strong> {{ optional($appointment->cancelled_at)->format('d-m-Y H:i') ?? '-' }}</p>
    @endif
</div>