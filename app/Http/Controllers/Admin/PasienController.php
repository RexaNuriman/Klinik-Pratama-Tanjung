<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PasienController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = $request->query('search');

        $pasiens = User::where('role', 'pasien')
            ->when($status, function ($query, $status) {
                $query->where('verification_status', $status);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        return view('admin.pasiens.index', compact('pasiens', 'status', 'search'));
    }

    public function create(): View
    {
        return view('admin.pasiens.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'nik' => ['required', 'digits:16', 'unique:users,nik'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'birth_date' => ['nullable', 'date'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $pasien = User::create([
            'name' => $validated['name'],
            'nik' => $validated['nik'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'birth_date' => $validated['birth_date'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'pasien',
            'verification_status' => 'verified',
            'email_verified_at' => now(),
        ]);

        Notification::create([
            'user_id' => $pasien->id,
            'title' => 'Akun Pasien Terverifikasi',
            'message' => 'Data pasien Anda telah ditambahkan dan diverifikasi oleh petugas Klinik Pratama Tanjung.',
            'is_read' => false,
        ]);

        return redirect()->route('admin.pasiens.index')
            ->with('success', 'Data pasien baru berhasil ditambahkan.');
    }

    public function show(User $pasien): View
    {
        abort_if($pasien->role !== 'pasien', 404);

        return view('admin.pasiens.show', compact('pasien'));
    }

    public function edit(User $pasien): View
    {
        abort_if($pasien->role !== 'pasien', 404);

        return view('admin.pasiens.edit', compact('pasien'));
    }

    public function update(Request $request, User $pasien): RedirectResponse
    {
        abort_if($pasien->role !== 'pasien', 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'nik' => ['required', 'digits:16', Rule::unique('users', 'nik')->ignore($pasien->id)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($pasien->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'gender' => ['nullable', Rule::in(['Laki-laki', 'Perempuan'])],
            'birth_date' => ['nullable', 'date'],
        ]);

        $pasien->update($validated);

        return redirect()->route('admin.pasiens.index')
            ->with('success', 'Data pasien ' . $pasien->name . ' berhasil diperbarui.');
    }

    public function verify(Request $request, User $pasien): RedirectResponse
    {
        abort_if($pasien->role !== 'pasien', 404);

        $validated = $request->validate([
            'decision' => ['required', Rule::in(['verified', 'rejected'])],
            'verification_note' => [
                'nullable',
                'string',
                'max:500',
                Rule::requiredIf(fn () => $request->input('decision') === 'rejected'),
            ],
        ], [
            'decision.required' => 'Keputusan verifikasi wajib dipilih.',
            'verification_note.required' => 'Catatan perbaikan wajib diisi jika data pasien ditolak.',
        ]);

        $note = $validated['decision'] === 'rejected'
            ? trim((string) $validated['verification_note'])
            : null;

        $pasien->update([
            'verification_status' => $validated['decision'],
            'verification_note' => $note,
        ]);

        if ($validated['decision'] === 'verified') {
            Notification::create([
                'user_id' => $pasien->id,
                'title' => 'Data Pasien Terverifikasi',
                'message' => 'Data diri Anda telah diperiksa dan dinyatakan sesuai oleh petugas Klinik Pratama Tanjung.',
                'is_read' => false,
            ]);
            $msg = 'Data pasien ' . $pasien->name . ' berhasil diverifikasi dan notifikasi telah dikirim.';
        } else {
            Notification::create([
                'user_id' => $pasien->id,
                'title' => 'Perbaikan Data Pasien Diperlukan',
                'message' => 'Data pasien Anda ditolak. Catatan perbaikan: ' . $note,
                'is_read' => false,
            ]);
            $msg = 'Data pasien ' . $pasien->name . ' ditolak dengan catatan perbaikan dan notifikasi telah dikirim.';
        }

        return redirect()->route('admin.pasiens.index')->with('success', $msg);
    }

    public function destroy(User $pasien): RedirectResponse
    {
        abort_if($pasien->role !== 'pasien', 404);

        $name = $pasien->name;
        $pasien->delete();

        return redirect()->route('admin.pasiens.index')
            ->with('success', 'Data pasien ' . $name . ' berhasil dihapus.');
    }
}
