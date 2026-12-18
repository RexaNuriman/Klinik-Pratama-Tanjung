<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $poliId = $request->query('poli_id');

        $polis = Poli::orderBy('code')->get();

        $dokters = Dokter::with('poli')
            ->when($poliId, function ($query, $poliId) {
                $query->where('poli_id', $poliId);
            })
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('specialist', 'like', "%{$search}%")
                    ->orWhere('schedule_days', 'like', "%{$search}%");
            })
            ->orderBy('name')
            ->get();

        return view('admin.dokters.index', compact('dokters', 'polis', 'search', 'poliId'));
    }

    public function create(): View
    {
        $polis = Poli::orderBy('code')->get();

        return view('admin.dokters.create', compact('polis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'exists:polis,id'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'specialist' => ['required', 'string', 'min:2', 'max:120'],
            'schedule_days' => ['required', 'string', 'max:255'],
            'session_times' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ], [
            'poli_id.required' => 'Poli wajib dipilih.',
            'poli_id.exists' => 'Poli yang dipilih tidak valid.',
            'name.required' => 'Nama dokter wajib diisi.',
            'name.min' => 'Nama dokter minimal 3 karakter.',
            'specialist.required' => 'Spesialisasi / jabatan dokter wajib diisi.',
            'schedule_days.required' => 'Hari praktik wajib diisi (contoh: Senin,Rabu,Jumat).',
            'session_times.required' => 'Jam / sesi praktik wajib diisi (contoh: 08.00,09.00,10.00).',
        ]);

        Dokter::create($validated);

        return redirect()->route('admin.dokters.index')
            ->with('success', 'Data dokter dan jadwal praktik berhasil ditambahkan.');
    }

    public function show(Dokter $dokter): View
    {
        $dokter->load('poli');

        return view('admin.dokters.show', compact('dokter'));
    }

    public function edit(Dokter $dokter): View
    {
        $polis = Poli::orderBy('code')->get();

        return view('admin.dokters.edit', compact('dokter', 'polis'));
    }

    public function update(Request $request, Dokter $dokter): RedirectResponse
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'exists:polis,id'],
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'specialist' => ['required', 'string', 'min:2', 'max:120'],
            'schedule_days' => ['required', 'string', 'max:255'],
            'session_times' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
        ], [
            'poli_id.required' => 'Poli wajib dipilih.',
            'poli_id.exists' => 'Poli yang dipilih tidak valid.',
            'name.required' => 'Nama dokter wajib diisi.',
            'name.min' => 'Nama dokter minimal 3 karakter.',
            'specialist.required' => 'Spesialisasi / jabatan dokter wajib diisi.',
            'schedule_days.required' => 'Hari praktik wajib diisi.',
            'session_times.required' => 'Jam / sesi praktik wajib diisi.',
        ]);

        $dokter->update($validated);

        return redirect()->route('admin.dokters.index')
            ->with('success', 'Data dokter dan jadwal praktik berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        $dokter->delete();

        return redirect()->route('admin.dokters.index')
            ->with('success', 'Data dokter berhasil dihapus.');
    }
}
