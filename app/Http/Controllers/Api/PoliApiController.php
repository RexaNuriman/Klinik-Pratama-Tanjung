<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PoliApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $polis = Poli::with('dokters')
            ->when($request->query('search'), function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            })
            ->orderBy('code')
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Daftar poli Klinik Pratama Tanjung berhasil diambil.',
            'total' => $polis->count(),
            'data' => $polis,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $poli = Poli::with('dokters')->find($id);

        if (! $poli) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data poli tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail poli berhasil diambil.',
            'data' => $poli,
        ]);
    }
}
