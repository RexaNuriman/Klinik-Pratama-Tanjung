<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentController extends Controller
{
    private array $doctorsByPoli = [
        'Poli Umum' => ['dr. Nur Fanany', 'dr. Budi Santoso', 'dr. Mona', 'dr. Dinda', 'dr. Joko Mulyanto', 'dr. Yudhi Wibowo', 'dr. Ratna', 'dr. Erni', 'dr. Anggiriani'],
        'Poli Gigi' => ['drg. Siti Aminah', 'drg. Lilian', 'drg. Taura', 'drg. Fitri Fauziah'],
        'KIA' => ['dr. Rina Wijaya, Sp.A', 'dr. Krisnawati Wijaya', 'dr. Andi Pratama, Sp.OG']
    ];

    // READ (List Data CRUD + Form Pendaftaran)
    public function index()
    {
        $appointments = Appointment::latest()->get();

        return view('pendaftaran', compact('appointments'));
    }

    // CREATE + VALIDASI SERVER-SIDE -> Redirect ke Bukti Booking
    public function store(Request $request)
    {
        $validated = $this->validateAppointment($request);

        // Generate nomor antrian otomatis berdasarkan tanggal kunjungan
        $urutan = Appointment::whereDate('tanggal_kunjungan', $validated['tanggal_kunjungan'])->count() + 1;
        $validated['nomor_antrian'] = 'A-' . str_pad($urutan, 3, '0', STR_PAD_LEFT);

        $appointment = Appointment::create($validated);

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Jadwal konsultasi Anda berhasil dipesan.');
    }

    // READ (Halaman Bukti Booking sesuai Desain)
    public function show(Appointment $appointment)
    {
        return view('appointments.show', compact('appointment'));
    }

    // READ (Halaman Cek Antrean / Daftar Semua Booking)
    public function queue()
    {
        $appointments = Appointment::orderBy('tanggal_kunjungan')
            ->orderBy('id')
            ->get();

        return view('pendaftaran', compact('appointments'));
    }

    // UPDATE (Form Edit Data)
    public function edit(Appointment $appointment)
    {
        return view('appointments.edit', compact('appointment'));
    }

    // UPDATE (Simpan Perubahan + Validasi Server-Side)
    public function update(Request $request, Appointment $appointment)
    {
        $validated = $this->validateAppointment($request);

        $appointment->update($validated);

        return redirect()
            ->route('appointments.show', $appointment)
            ->with('success', 'Data bukti booking berhasil diperbarui.');
    }

    // DELETE (Batalkan / Hapus Booking)
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return redirect()
            ->route('home')
            ->with('success', 'Booking berhasil dibatalkan dan dihapus.');
    }

    public function cancel(Request $request, Appointment $appointment)
{
    if ($appointment->status === 'cancelled') {
        return redirect()
            ->route('home')
            ->withErrors(['status' => 'Booking sudah dibatalkan sebelumnya.'])
            ->with('error', 'Booking sudah dibatalkan sebelumnya.');
    }

    $validated = $request->validate([
        'cancellation_reason' => ['required', 'string', 'max:100'],
        'cancellation_note'   => ['nullable', 'string', 'max:500'],
    ], [
        'cancellation_reason.required' => 'Alasan pembatalan wajib dipilih.',
        'cancellation_reason.max'      => 'Alasan pembatalan maksimal 100 karakter.',
        'cancellation_note.max'        => 'Catatan tambahan maksimal 500 karakter.',
    ]);

    DB::transaction(function () use ($appointment, $validated) {
        $appointment->update([
            'status'              => 'cancelled',
            'cancellation_reason' => $validated['cancellation_reason'],
            'cancellation_note'   => $validated['cancellation_note'] ?? null,
            'cancelled_at'        => now(),
        ]);
    });

    return redirect()
        ->route('home')
        ->with('success', 'Booking #' . $appointment->id . ' berhasil dibatalkan. Silakan daftar ulang jika diperlukan.');
}

    private function validateAppointment(Request $request): array
    {
        return $request->validate([
            'poli' => ['required', 'string', 'in:' . implode(',', array_keys($this->doctorsByPoli))],
            'dokter' => [
                'required',
                'string',
                function ($attribute, $value, $fail) use ($request) {
                    $allowedDoctors = $this->doctorsByPoli[$request->poli] ?? [];
                    if (!in_array($value, $allowedDoctors, true)) {
                        $fail('Dokter yang dipilih tidak sesuai dengan poli.');
                    }
                },
            ],
            'tanggal_kunjungan' => ['required', 'date'],
            'sesi' => ['required', 'string', 'in:Sesi Pagi - 10.00 WIB,Sesi Siang - 13.00 WIB,Sesi Sore - 16.00 WIB'],
            'keluhan' => ['nullable', 'string', 'max:500'],
        ], [
            'poli.required' => 'Poli / layanan wajib dipilih.',
            'dokter.required' => 'Dokter wajib dipilih.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'sesi.required' => 'Sesi / jam wajib dipilih.',
        ]);
    }
}