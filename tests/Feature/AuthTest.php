<?php

namespace Tests\Feature;

use App\Models\AdminAlert;
use App\Models\LoginAttempt;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    // Mengisi 4 akun admin dari seeder, lalu mengambil akun Aaspina.
    private function admin(): User
    {
        $this->seed(UserSeeder::class);

        return User::where('email', 'aaspina@damarpayung.test')->firstOrFail();
    }

    private function customer(): User
    {
        return User::create([
            'name' => 'Pelanggan',
            'email' => 'pelanggan@damarpayung.test',
            'password' => 'rahasia123',
            'role' => 'customer',
        ]);
    }

    private function failLogin(string $email, int $times): void
    {
        for ($i = 0; $i < $times; $i++) {
            $this->post('/login', ['email' => $email, 'password' => 'salah']);
        }
    }

    public function test_halaman_login_tampil(): void
    {
         $this->get('/login')->assertOk()->assertSee('Masuk Panel Admin')->assertSee('Lupa kata sandi?');
    }

        public function test_halaman_lupa_sandi_tampil(): void
    {
        $this->get('/lupa-sandi')->assertOk()->assertSee('Lupa Kata Sandi?');
    }

    public function test_tamu_dialihkan_dari_admin_ke_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_admin_bisa_login_dan_tercatat(): void
    {
        $admin = $this->admin();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);
        $this->assertDatabaseHas('login_attempts', ['email' => $admin->email, 'status' => 'success']);
    }

    public function test_kata_sandi_salah_ditolak_dan_tercatat(): void
    {
        $admin = $this->admin();

        $this->from('/login')->post('/login', ['email' => $admin->email, 'password' => 'salah'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);

        $this->assertGuest();
        $this->assertSame(1, LoginAttempt::where('status', 'failed')->count());
    }

    public function test_email_tidak_terdaftar_mendapat_pesan_yang_sama(): void
    {
        $this->admin();

        $this->from('/login')->post('/login', ['email' => 'tidakada@damarpayung.test', 'password' => 'salah'])
            ->assertSessionHasErrors(['email' => 'Email atau kata sandi salah.']);
    }

    public function test_tiga_kali_gagal_membuat_satu_notifikasi_per_admin(): void
    {
        $admin = $this->admin();

        $this->failLogin($admin->email, 3);

        $this->assertSame(4, AdminAlert::count());   // 4 admin, masing-masing satu notifikasi
        $this->assertTrue(AdminAlert::where('user_id', $admin->id)->exists());
    }

    public function test_percobaan_keempat_tidak_membuat_notifikasi_lagi(): void
    {
        $admin = $this->admin();

        $this->failLogin($admin->email, 4);

        $this->assertSame(4, AdminAlert::count());
    }

    public function test_dua_kali_gagal_belum_membuat_notifikasi(): void
    {
        $admin = $this->admin();

        $this->failLogin($admin->email, 2);

        $this->assertSame(0, AdminAlert::count());
    }

    public function test_lima_kali_gagal_mengunci_login_walau_sandi_benar(): void
    {
        $admin = $this->admin();

        $this->failLogin($admin->email, 5);

        $this->from('/login')->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_akun_non_admin_tidak_bisa_login(): void
    {
        $this->admin();
        $customer = $this->customer();

        $this->from('/login')->post('/login', ['email' => $customer->email, 'password' => 'rahasia123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_akun_non_admin_mendapat_403_di_admin(): void
    {
        $this->admin();

        $this->actingAs($this->customer())->get('/admin')->assertForbidden();
    }

    public function test_admin_yang_sudah_login_dialihkan_dari_login_ke_dasbor(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/login')->assertRedirect('/admin');
    }

    public function test_logout_mengeluarkan_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/logout')->assertRedirect('/');

        $this->assertGuest();
    }
}
