<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Dokter;
use App\Models\Notification;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AntreanController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $poliFilter = $request->query('poli_id');
        $search = $request->query('search');

        $riwayatAntreans = Antrean::with(['poli', 'dokter'])
            ->where('user_id', $request->user()->id)
            ->when($statusFilter && $statusFilter !== 'all', function ($query) use ($statusFilter) {
                $query->where('status', $statusFilter);
            })
            ->latest()
            ->get();

        $antreanAktifPoli = Antrean::with(['poli', 'dokter'])
            ->whereIn('status', ['scheduled', 'waiting'])
            ->when($poliFilter, function ($query, $poliId) {
                $query->where('poli_id', $poliId);
            })
            ->when($search, function ($query, $search) {
                $query->where('queue_code', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            })
            ->orderBy('id')
            ->get();

        $polis = Poli::orderBy('code')->get();

        return view('pasien.antreans.index', compact(
            'riwayatAntreans',
            'antreanAktifPoli',
            'polis',
            'statusFilter',
            'poliFilter',
            'search'
        ));
    }

    public function create(Request $request): View
    {
        $polis = Poli::with('dokters')->orderBy('code')->get();
        $dokters = Dokter::with('poli')->orderBy('name')->get();
        $selectedPoliId = $request->query('poli_id');
        $selectedDokterId = $request->query('dokter_id');

        return view('pasien.antreans.create', compact(
            'polis',
            'dokters',
            'selectedPoliId',
            'selectedDokterId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'exists:polis,id'],
            'dokter_id' => ['nullable', 'exists:dokters,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'session_time' => ['required', 'string', 'max:80'],
            'complaint' => ['nullable', 'string', 'max:500'],
        ], [
            'poli_id.required' => 'Poli / layanan wajib dipilih.',
            'poli_id.exists' => 'Poli yang dipilih tidak valid.',
            'dokter_id.exists' => 'Dokter yang dipilih tidak valid.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.date' => 'Format tanggal kunjungan tidak valid.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'session_time.required' => 'Sesi / jam kunjungan wajib dipilih.',
        ]);

        $poli = Poli::findOrFail($validated['poli_id']);

        $countToday = Antrean::where('poli_id', $poli->id)
            ->whereDate('visit_date', $validated['visit_date'])
            ->count() + 1;

        $queueCode = strtoupper($poli->code) . '-' . str_pad((string) $countToday, 2, '0', STR_PAD_LEFT);

        $antrean = Antrean::create([
            'user_id' => $request->user()->id,
            'poli_id' => $poli->id,
            'dokter_id' => $validated['dokter_id'] ?? null,
            'queue_code' => $queueCode,
            'visit_date' => $validated['visit_date'],
            'session_time' => $validated['session_time'],
            'complaint' => $validated['complaint'] ?? null,
            'status' => 'scheduled',
        ]);

        Notification::create([
            'user_id' => $request->user()->id,
            'title' => 'Antrean Aktif Berhasil',
            'message' => "Jadwal konsultasi Anda di {$poli->name} terdaftar dengan nomor antrean {$queueCode}.",
            'is_read' => false,
        ]);

        return redirect()->route('pasien.antreans.show', $antrean)
            ->with('success', 'Booking janji temu berhasil! Nomor antrean Anda: ' . $queueCode);
    }

    public function show(Request $request, int $id): View
    {
        $antrean = Antrean::with(['poli', 'dokter', 'user'])
            ->where('user_id', $request->user()->id)
            ->find($id);

        return view('pasien.antreans.show', compact('antrean'));
    }

    public function edit(Request $request, Antrean $antrean): View
    {
        abort_if($antrean->user_id !== $request->user()->id, 403);

        $polis = Poli::with('dokters')->orderBy('code')->get();
        $dokters = Dokter::with('poli')->orderBy('name')->get();

        return view('pasien.antreans.edit', compact('antrean', 'polis', 'dokters'));
    }

    public function update(Request $request, Antrean $antrean): RedirectResponse
    {
        abort_if($antrean->user_id !== $request->user()->id, 403);

        $validated = $request->validate([
            'poli_id' => ['required', 'exists:polis,id'],
            'dokter_id' => ['nullable', 'exists:dokters,id'],
            'visit_date' => ['required', 'date', 'after_or_equal:today'],
            'session_time' => ['required', 'string', 'max:80'],
            'complaint' => ['nullable', 'string', 'max:500'],
        ], [
            'poli_id.required' => 'Poli / layanan wajib dipilih.',
            'visit_date.required' => 'Tanggal kunjungan wajib diisi.',
            'visit_date.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'session_time.required' => 'Sesi / jam kunjungan wajib dipilih.',
        ]);

        $antrean->update($validated);

        return redirect()->route('pasien.antreans.index')
            ->with('success', 'Jadwal antrean ' . $antrean->queue_code . ' berhasil diperbarui.');
    }

    public function destroy(Request $request, Antrean $antrean): RedirectResponse
    {
        abort_if($antrean->user_id !== $request->user()->id, 403);

        $code = $antrean->queue_code;
        $antrean->delete();

        return redirect()->route('pasien.antreans.index')
            ->with('success', 'Antrean ' . $code . ' berhasil dibatalkan/dihapus.');
    }
}
