<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AppointmentApiController extends Controller
{
    // GET /api/appointments -> Ambil semua data booking
    public function index()
    {
        $appointments = Appointment::latest()->get();

        return response()->json([
            'status' => 'success',
            'total' => $appointments->count(),
            'data' => $appointments,
        ], 200);
    }

    // GET /api/appointments/{id} -> Ambil satu bukti booking spesifik
    public function show($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data bukti booking tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $appointment,
        ], 200);
    }

    // POST /api/appointments/{id}/cancel -> Batalkan booking
    public function cancel(Request $request, $id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data bukti booking tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'cancellation_reason' => ['required', 'string', 'max:100'],
            'cancellation_note'   => ['nullable', 'string', 'max:500'],
        ]);

        if ($appointment->status === 'cancelled') {
            return response()->json([
                'message' => 'Booking sudah dibatalkan sebelumnya.',
            ], 409);
        }

        DB::transaction(function () use ($appointment, $validated) {
            $appointment->update([
                'status'              => 'cancelled',
                'cancellation_reason' => $validated['cancellation_reason'],
                'cancellation_note'   => $validated['cancellation_note'] ?? null,
                'cancelled_at'        => now(),
            ]);
        });

        return response()->json([
            'message' => 'Booking berhasil dibatalkan.',
            'data'    => $appointment->fresh(),
        ], 200);
    }
}