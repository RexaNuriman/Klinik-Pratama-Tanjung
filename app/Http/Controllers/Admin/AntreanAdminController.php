<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Antrean;
use App\Models\Notification;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AntreanAdminController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $poliId = $request->query('poli_id');

        $polis = Poli::orderBy('code')->get();

        $antreans = Antrean::with(['user', 'poli', 'dokter'])
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($poliId, function ($query, $poliId) {
                $query->where('poli_id', $poliId);
            })
            ->latest()
            ->get();

        return view('admin.antreans.index', compact('antreans', 'polis', 'status', 'poliId'));
    }

    public function updateStatus(Request $request, Antrean $antrean): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['scheduled', 'waiting', 'completed', 'cancelled'])],
        ], [
            'status.required' => 'Status antrean wajib dipilih.',
            'status.in' => 'Status antrean tidak valid.',
        ]);

        $antrean->update(['status' => $validated['status']]);

        $labelStatus = match ($validated['status']) {
            'scheduled' => 'Dijadwalkan',
            'waiting' => 'Menunggu / Dipanggil',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
        };

        Notification::create([
            'user_id' => $antrean->user_id,
            'title' => 'Update Status Antrean ' . $antrean->queue_code,
            'message' => "Status antrean {$antrean->queue_code} Anda telah diperbarui menjadi: {$labelStatus}.",
            'is_read' => false,
        ]);

        return redirect()->route('admin.antreans.index')
            ->with('success', 'Status antrean ' . $antrean->queue_code . ' diubah menjadi ' . $labelStatus . '.');
    }

    public function destroy(Antrean $antrean): RedirectResponse
    {
        $code = $antrean->queue_code;
        $antrean->delete();

        return redirect()->route('admin.antreans.index')
            ->with('success', 'Data antrean ' . $code . ' berhasil dihapus.');
    }
}
