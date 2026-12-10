<?php

namespace Tests\Feature;

use App\Models\AdminAlert;
use App\Models\LoginAttempt;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(UserSeeder::class);

        return User::where('email', 'aaspina@damarpayung.test')->firstOrFail();
    }

    private function attempt(string $email, string $status): LoginAttempt
    {
        return LoginAttempt::create([
            'email' => $email,
            'status' => $status,
            'ip_address' => '127.0.0.1',
            'attempted_at' => now(),
        ]);
    }

    public function test_tamu_dialihkan_dari_halaman_keamanan(): void
    {
        $this->get('/admin/keamanan-login')->assertRedirect('/login');
    }

    public function test_dasbor_tampil_untuk_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin')
            ->assertOk()
            ->assertSee('Notifikasi Keamanan');
    }

    public function test_halaman_keamanan_kosong_menampilkan_keterangan(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/keamanan-login')
            ->assertOk()
            ->assertSee('Belum ada notifikasi keamanan.')
            ->assertSee('Belum ada riwayat login.');
    }

    public function test_riwayat_login_tampil_di_halaman_keamanan(): void
    {
        $admin = $this->admin();
        $this->attempt('orang@damarpayung.test', 'failed');

        $this->actingAs($admin)->get('/admin/keamanan-login')
            ->assertOk()
            ->assertSee('orang@damarpayung.test')
            ->assertSee('Riwayat Percobaan Login');
    }

    public function test_email_yang_gagal_lima_kali_ditampilkan_sebagai_terkunci(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->attempt('terkunci@damarpayung.test', 'failed');
        }

        $this->actingAs($admin)->get('/admin/keamanan-login')
            ->assertSee('Login sedang dikunci untuk:')
            ->assertSee('terkunci@damarpayung.test');
    }

    public function test_empat_kali_gagal_belum_dianggap_terkunci(): void
    {
        $admin = $this->admin();

        for ($i = 0; $i < 4; $i++) {
            $this->attempt('hampir@damarpayung.test', 'failed');
        }

        $this->actingAs($admin)->get('/admin/keamanan-login')
            ->assertDontSee('Login sedang dikunci untuk:');
    }

    public function test_admin_bisa_menandai_notifikasi_sudah_dibaca(): void
    {
        $admin = $this->admin();
        $alert = AdminAlert::create(['user_id' => $admin->id, 'message' => 'Tes notifikasi']);

        $this->actingAs($admin)->patch("/admin/notifikasi/{$alert->id}/baca")->assertRedirect();

        $this->assertTrue($alert->fresh()->is_read);
    }

    public function test_admin_tidak_bisa_membaca_notifikasi_milik_admin_lain(): void
    {
        $admin = $this->admin();
        $lain = User::where('email', 'aghar@damarpayung.test')->firstOrFail();
        $alert = AdminAlert::create(['user_id' => $lain->id, 'message' => 'Milik orang lain']);

        $this->actingAs($admin)->patch("/admin/notifikasi/{$alert->id}/baca")->assertForbidden();

        $this->assertFalse($alert->fresh()->is_read);
    }

    public function test_tandai_semua_dibaca_hanya_untuk_notifikasi_sendiri(): void
    {
        $admin = $this->admin();
        $lain = User::where('email', 'aghar@damarpayung.test')->firstOrFail();
        $milikku = AdminAlert::create(['user_id' => $admin->id, 'message' => 'A']);
        $milikLain = AdminAlert::create(['user_id' => $lain->id, 'message' => 'B']);

        $this->actingAs($admin)->post('/admin/notifikasi/baca-semua');

        $this->assertTrue($milikku->fresh()->is_read);
        $this->assertFalse($milikLain->fresh()->is_read);
    }
}
