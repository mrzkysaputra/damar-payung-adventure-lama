<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAlert;
use App\Models\LoginAttempt;
use App\Services\LoginMonitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class SecurityController extends Controller
{
    public function index(Request $request): View
    {
        return view('admin.security.index', [
            // Notifikasi milik admin yang sedang login; yang belum dibaca di atas.
            'alerts' => AdminAlert::where('user_id', $request->user()->id)
                ->orderBy('is_read')
                ->latest()
                ->take(10)
                ->get(),

            // Email yang sedang terkunci: gagal >= LOCK_AT kali dalam WINDOW menit terakhir.
            'locked' => LoginAttempt::select('email', DB::raw('count(*) as total'))
                ->where('status', 'failed')
                ->where('attempted_at', '>=', now()->subMinutes(LoginMonitor::WINDOW))
                ->groupBy('email')
                ->havingRaw('count(*) >= ?', [LoginMonitor::LOCK_AT])
                ->get(),

            // Email yang dianggap mencurigakan: gagal >= THRESHOLD kali dalam WINDOW menit terakhir.
            'suspicious' => LoginAttempt::where('status', 'failed')
                ->where('attempted_at', '>=', now()->subMinutes(LoginMonitor::WINDOW))
                ->groupBy('email')
                ->havingRaw('count(*) >= ?', [LoginMonitor::THRESHOLD])
                ->pluck('email'),

            // Riwayat percobaan login, terbaru di atas.
            'attempts' => LoginAttempt::orderByDesc('attempted_at')
                ->orderByDesc('id')
                ->paginate(15),
        ]);
    }
}