<?php

namespace App\Services;

use App\Models\AdminAlert;
use App\Models\LoginAttempt;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class LoginMonitor
{
    public const THRESHOLD = 3;   // gagal 3x dalam 15 menit = mencurigakan
    public const LOCK_AT = 5;     // gagal 5x = login ditolak sementara
    public const WINDOW = 15;     // menit

    public function failedCount(string $email): int
    {
        return LoginAttempt::where('email', $email)
            ->where('status', 'failed')
            ->where('attempted_at', '>=', now()->subMinutes(self::WINDOW))
            ->count();
    }

    public function isLocked(string $email): bool
    {
        return $this->failedCount($email) >= self::LOCK_AT;
    }

    /** Dipanggil setelah satu percobaan gagal dicatat. Notifikasi dibuat tepat sekali per jendela waktu. */
    public function report(LoginAttempt $attempt): void
    {
        $count = $this->failedCount($attempt->email);

        if ($count !== self::THRESHOLD) {
            return;
        }

        $message = "Percobaan login gagal {$count} kali untuk {$attempt->email} dari IP {$attempt->ip_address}.";

        foreach (User::where('role', 'admin')->get() as $admin) {
            AdminAlert::create([
                'user_id' => $admin->id,
                'login_attempt_id' => $attempt->id,
                'message' => $message,
            ]);
        }

        // Titik pengembangan lanjutan: kirim juga lewat WhatsApp/email (NotifService).
        Log::warning($message);
    }
}
