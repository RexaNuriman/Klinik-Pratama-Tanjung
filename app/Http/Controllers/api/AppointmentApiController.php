<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Appointment;

class AppointmentApiController extends Controller
{
    // GET /api/appointments -> Ambil semua data janji temu
    public function index()
    {
        $appointments = Appointment::latest()->get();

        return response()->json([
            'status' => 'success',
            'total' => $appointments->count(),
            'data' => $appointments,
        ], 200);
    }

    // GET /api/appointments/{id} -> Ambil satu data spesifik
    public function show($id)
    {
        $appointment = Appointment::find($id);

        if (!$appointment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data janji temu tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'data' => $appointment,
        ], 200);
    }
}