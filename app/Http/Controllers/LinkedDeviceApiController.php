<?php

namespace App\Http\Controllers;

use App\Models\LinkedDevice;
use Illuminate\Http\Request;

class LinkedDeviceApiController extends Controller
{
    // GET: Menampilkan semua perangkat
    public function index(Request $request)
    {
        $devices = LinkedDevice::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Data perangkat berhasil diambil.',
            'data' => $devices,
        ]);
    }

    // GET: Menampilkan detail perangkat
    public function show(Request $request, $id)
    {
        $device = LinkedDevice::where('user_id', $request->user()->id)
            ->find($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail perangkat berhasil diambil.',
            'data' => $device,
        ]);
    }

    // POST: Menambahkan perangkat
    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_name' => 'required|string|max:255',
            'device_type' => 'required|in:mobile,desktop,tablet',
            'location' => 'nullable|string|max:255',
            'is_current' => 'nullable|boolean',
        ]);

        if ($request->boolean('is_current')) {
            LinkedDevice::where('user_id', $request->user()->id)
                ->update(['is_current' => false]);
        }

        $device = LinkedDevice::create([
            ...$validated,
            'user_id' => $request->user()->id,
            'ip_address' => $request->ip(),
            'last_active_label' => 'Aktif sekarang',
            'is_current' => $request->boolean('is_current'),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil ditambahkan.',
            'data' => $device,
        ], 201);
    }

    // PUT: Mengubah perangkat
    public function update(Request $request, $id)
    {
        $device = LinkedDevice::where('user_id', $request->user()->id)
            ->find($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan.',
            ], 404);
        }

        $validated = $request->validate([
            'device_name' => 'sometimes|required|string|max:255',
            'device_type' => 'sometimes|required|in:mobile,desktop,tablet',
            'location' => 'sometimes|nullable|string|max:255',
            'is_current' => 'sometimes|boolean',
        ]);

        if (($validated['is_current'] ?? false) === true) {
            LinkedDevice::where('user_id', $request->user()->id)
                ->update(['is_current' => false]);
        }

        $device->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil diperbarui.',
            'data' => $device->fresh(),
        ]);
    }

    // DELETE: Menghapus perangkat
    public function destroy(Request $request, $id)
    {
        $device = LinkedDevice::where('user_id', $request->user()->id)
            ->find($id);

        if (!$device) {
            return response()->json([
                'success' => false,
                'message' => 'Perangkat tidak ditemukan.',
            ], 404);
        }

        $device->delete();

        return response()->json([
            'success' => true,
            'message' => 'Perangkat berhasil dihapus.',
        ]);
    }
}