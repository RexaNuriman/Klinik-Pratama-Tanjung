<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AntreanApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $antreans = Antrean::with(['user:id,name,nik,phone', 'poli:id,name,code', 'dokter:id,name,specialist'])
            ->when($request->query('poli_id'), function ($query, $poliId) {
                $query->where('poli_id', $poliId);
            })
            ->when($request->query('status'), function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($request->query('date'), function ($query, $date) {
                $query->whereDate('visit_date', $date);
            })
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data antrean Klinik Pratama Tanjung berhasil diambil.',
            'total' => $antreans->count(),
            'data' => $antreans,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $antrean = Antrean::with(['user:id,name,nik,phone', 'poli:id,name,code', 'dokter:id,name,specialist,schedule_days,session_times'])
            ->find($id);

        if (! $antrean) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data antrean tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail antrean berhasil diambil.',
            'data' => $antrean,
        ]);
    }
}
