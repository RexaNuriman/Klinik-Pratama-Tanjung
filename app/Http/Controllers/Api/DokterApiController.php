<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DokterApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $dokters = Dokter::with('poli')
            ->when($request->query('poli_id'), function ($query, $poliId) {
                $query->where('poli_id', $poliId);
            })
            ->when($request->query('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('specialist', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar dokter dan jadwal praktik berhasil diambil.',
            'total' => $dokters->count(),
            'data' => $dokters,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $dokter = Dokter::with('poli')->find($id);

        if (! $dokter) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data dokter tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail dokter berhasil diambil.',
            'data' => $dokter,
        ]);
    }
}
