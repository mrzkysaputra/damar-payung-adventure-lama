<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curug;
use App\Models\VisitQuota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurugQuotaController extends Controller
{
    public function index(Curug $curug): View
    {
        $quotas = $curug->quotas()
            ->whereDate('date', '>=', today())
            ->orderBy('date')
            ->paginate(15);

        return view('admin.curugs.quotas', compact('curug', 'quotas'));
    }

    public function store(Request $request, Curug $curug): RedirectResponse
    {
        $data = $request->validate([
            'date' => ['required', 'date', 'after_or_equal:today'],
            'max_quota' => ['required', 'integer', 'min:1', 'max:5000'],
        ]);

        $existing = VisitQuota::where('curug_id', $curug->id)->whereDate('date', $data['date'])->first();

        if ($existing && $data['max_quota'] < $existing->used) {
            return back()->withErrors([
                'max_quota' => "Kuota tidak boleh di bawah jumlah yang sudah terpakai ({$existing->used}).",
            ])->withInput();
        }

        VisitQuota::updateOrCreate(
            ['curug_id' => $curug->id, 'date' => $data['date']],
            ['max_quota' => $data['max_quota']],
        );

        return back()->with('success', 'Kuota harian disimpan.');
    }

    public function destroy(VisitQuota $quota): RedirectResponse
    {
        if ($quota->used > 0) {
            return back()->with('error', 'Kuota sudah terpakai pesanan dan tidak dapat dihapus.');
        }

        $quota->delete();

        return back()->with('success', 'Kuota dihapus.');
    }
}
