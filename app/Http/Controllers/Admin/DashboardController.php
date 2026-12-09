<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAlert;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Tahap 4: dasbor dengan notifikasi dan ringkasan keamanan.
    // Rekap per paket ditambah di Tahap 7.
    public function index(Request $request): View
    {
        $today = now()->startOfDay();

        return view('admin.dashboard', [
            'alerts' => AdminAlert::where('user_id', $request->user()->id)
                ->orderBy('is_read')      // yang belum dibaca di atas
                ->latest()
                ->take(10)
                ->get(),
            'stats' => [
                'Admin aktif' => User::where('role', 'admin')->count(),
                'Login berhasil hari ini' => LoginAttempt::where('status', 'success')->where('attempted_at', '>=', $today)->count(),
                'Percobaan gagal hari ini' => LoginAttempt::where('status', 'failed')->where('attempted_at', '>=', $today)->count(),
            ],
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
