<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use Illuminate\Http\Request;

class AppointmentController extends Controller
{
    public function index()
    {
        return view('pendaftaran');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'poli' => 'required|string',
            'dokter' => 'required|string',
            'tanggal_kunjungan' => 'required|date',
            'sesi' => 'required|string',
            'keluhan' => 'nullable|string',
        ]);

        Appointment::create($validated);

        return redirect()
            ->route('pendaftaran.index')
            ->with('success', 'Pendaftaran Janji Temu berhasil disimpan!');

        $doctorsByPoli = [
    'Poli Umum' => ['dr. Nur Fanany', 'dr. Budi Santoso', 'dr. Mona', 'dr. Dinda', 'dr. Joko Mulyanto', 'dr. Yudhi Wibowo', 'dr. Ratna', 'dr. Erni', 'dr. Anggiriani'],
    'Poli Gigi' => ['drg. Siti Aminah', 'drg. Lilian', 'drg. Taura', 'drg. Fitri Fauziah'],
    'KIA' => ['dr. Rina Wijaya, Sp.A', 'dr. Krisnawati Wijaya', 'dr. Andi Pratama, Sp.OG'],
];

$validated = $request->validate([
    'poli' => 'required|string',
    'dokter' => [
        'required',
        'string',
        function ($attribute, $value, $fail) use ($request, $doctorsByPoli) {
            $allowedDoctors = $doctorsByPoli[$request->poli] ?? [];
            if (!in_array($value, $allowedDoctors, true)) {
                $fail('Dokter yang dipilih tidak sesuai dengan poli yang dipilih.');
            }
        },
    ],
    'tanggal_kunjungan' => 'required|date',
    'sesi' => 'required|string',
    'keluhan' => 'nullable|string',
]);
    }
}