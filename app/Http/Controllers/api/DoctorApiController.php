<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'data' => Doctor::all(),
        ]);
    }

    public function show($id)
    {
        // Mendukung pencarian lewat ID maupun slug
        $doctor = Doctor::where('id', $id)
            ->orWhere('slug', $id)
            ->firstOrFail();

        return response()->json([
            'data' => $doctor,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:doctors,slug',
            'poli' => 'required|string|max:100',
            'schedule' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $doctor = Doctor::create($validated);

        return response()->json([
            'message' => 'Data dokter berhasil ditambahkan',
            'data' => $doctor,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $doctor = Doctor::findOrFail($id);

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'slug' => 'sometimes|required|string|max:255|unique:doctors,slug,' . $doctor->id,
            'poli' => 'sometimes|required|string|max:100',
            'schedule' => 'nullable|string|max:255',
            'bio' => 'nullable|string',
        ]);

        $doctor->update($validated);

        return response()->json([
            'message' => 'Data dokter berhasil diperbarui',
            'data' => $doctor,
        ]);
    }

    public function destroy($id)
    {
        $doctor = Doctor::findOrFail($id);
        $doctor->delete();

        return response()->json([
            'message' => 'Data dokter berhasil dihapus',
        ]);
    }
}