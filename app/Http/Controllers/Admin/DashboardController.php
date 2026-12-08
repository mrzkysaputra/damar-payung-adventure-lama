<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAlert;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Versi sementara (Tahap 4): hanya memuat notifikasi. Rekap ditambah di Tahap 7.
    public function index(Request $request): View
    {
        return view('admin.dashboard', [
            'alerts' => AdminAlert::where('user_id', $request->user()->id)->latest()->take(10)->get(),
        ]);
    }

    public function readAlert(Request $request, AdminAlert $alert): RedirectResponse
    {
        abort_unless($alert->user_id === $request->user()->id, 403);
        $alert->update(['is_read' => true]);

        return back();
    }

    public function readAll(Request $request): RedirectResponse
    {
        AdminAlert::where('user_id', $request->user()->id)->update(['is_read' => true]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
