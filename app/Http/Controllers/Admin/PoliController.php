<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $polis = Poli::withCount(['dokters', 'antreans'])
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            })
            ->orderBy('code')
            ->get();

        return view('admin.polis.index', compact('polis', 'search'));
    }

    public function create(): View
    {
        return view('admin.polis.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:10', 'alpha_num', 'unique:polis,code'],
            'name' => ['required', 'string', 'min:3', 'max:100', 'unique:polis,name'],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'code.required' => 'Kode antrean poli wajib diisi (contoh: A, B, C).',
            'code.alpha_num' => 'Kode poli hanya boleh huruf atau angka.',
            'code.unique' => 'Kode poli sudah digunakan.',
            'name.required' => 'Nama poli wajib diisi.',
            'name.min' => 'Nama poli minimal 3 karakter.',
            'name.unique' => 'Nama poli sudah terdaftar.',
        ]);

        $validated['code'] = strtoupper($validated['code']);

        Poli::create($validated);

        return redirect()->route('admin.polis.index')
            ->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function show(Poli $poli): View
    {
        $poli->load('dokters');

        return view('admin.polis.show', compact('poli'));
    }

    public function edit(Poli $poli): View
    {
        return view('admin.polis.edit', compact('poli'));
    }

    public function update(Request $request, Poli $poli): RedirectResponse
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'string',
                'max:10',
                'alpha_num',
                Rule::unique('polis', 'code')->ignore($poli->id),
            ],
            'name' => [
                'required',
                'string',
                'min:3',
                'max:100',
                Rule::unique('polis', 'name')->ignore($poli->id),
            ],
            'description' => ['nullable', 'string', 'max:500'],
        ], [
            'code.required' => 'Kode antrean poli wajib diisi.',
            'code.unique' => 'Kode poli sudah digunakan oleh poli lain.',
            'name.required' => 'Nama poli wajib diisi.',
            'name.unique' => 'Nama poli sudah terdaftar.',
        ]);

        $validated['code'] = strtoupper($validated['code']);

        $poli->update($validated);

        return redirect()->route('admin.polis.index')
            ->with('success', 'Data poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        $poli->delete();

        return redirect()->route('admin.polis.index')
            ->with('success', 'Data poli berhasil dihapus.');
    }
}
