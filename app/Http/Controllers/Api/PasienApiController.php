<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PasienApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $pasiens = User::where('role', 'pasien')
            ->select([
                'id',
                'name',
                'nik',
                'email',
                'phone',
                'gender',
                'birth_date',
                'verification_status',
                'verification_note',
                'created_at',
            ])
            ->when($request->query('verification_status'), function ($query, $status) {
                $query->where('verification_status', $status);
            })
            ->when($request->query('search'), function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return response()->json([
            'status' => 'success',
            'message' => 'Data pasien Klinik Pratama Tanjung berhasil diambil.',
            'total' => $pasiens->count(),
            'data' => $pasiens,
        ]);
    }

    public function show(int $id): JsonResponse
    {
        $pasien = User::where('role', 'pasien')
            ->select([
                'id',
                'name',
                'nik',
                'email',
                'phone',
                'gender',
                'birth_date',
                'verification_status',
                'verification_note',
                'created_at',
            ])
            ->find($id);

        if (! $pasien) {
            return response()->json([
                'status' => 'error',
                'message' => 'Data pasien tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Detail pasien berhasil diambil.',
            'data' => $pasien,
        ]);
    }
}
