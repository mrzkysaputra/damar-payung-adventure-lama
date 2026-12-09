<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        $this->seed(UserSeeder::class);

        return User::where('email', 'aaspina@damarpayung.test')->firstOrFail();
    }

    private function dataBaru(array $override = []): array
    {
        return array_merge([
            'name' => 'Admin Baru',
            'email' => 'baru@damarpayung.test',
            'phone' => '081200000000',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $override);
    }

    public function test_tamu_dialihkan_dari_halaman_akun(): void
    {
        $this->get('/admin/accounts')->assertRedirect('/login');
    }

    public function test_daftar_akun_menampilkan_semua_admin(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/accounts')
            ->assertOk()
            ->assertSee('Aaspina')
            ->assertSee('Aghar Muzanni')
            ->assertSee('Rizky Saputra');
    }

    public function test_pencarian_menyaring_akun(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get('/admin/accounts?q=Aghar')
            ->assertOk()
            ->assertSee('Aghar Muzanni')
            ->assertDontSee('Gaudensius');
    }

    public function test_admin_bisa_menambah_akun(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/accounts', $this->dataBaru())
            ->assertRedirect('/admin/accounts');

        $this->assertDatabaseHas('users', ['email' => 'baru@damarpayung.test', 'role' => 'admin']);
    }

    public function test_kata_sandi_disimpan_dalam_bentuk_hash(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/accounts', $this->dataBaru());

        $baru = User::where('email', 'baru@damarpayung.test')->firstOrFail();
        $this->assertNotSame('rahasia123', $baru->password);
        $this->assertTrue(Hash::check('rahasia123', $baru->password));
    }

    public function test_email_yang_sudah_dipakai_ditolak(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/accounts', $this->dataBaru(['email' => 'aghar@damarpayung.test']))
            ->assertSessionHasErrors('email');

        $this->assertSame(4, User::count());
    }

    public function test_kata_sandi_pendek_dan_konfirmasi_beda_ditolak(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/accounts', $this->dataBaru([
            'password' => 'abc',
            'password_confirmation' => 'xyz',
        ]))->assertSessionHasErrors('password');

        $this->assertSame(4, User::count());
    }

    public function test_nomor_hp_harus_berupa_angka(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/accounts', $this->dataBaru(['phone' => 'abc123']))
            ->assertSessionHasErrors('phone');
    }

    public function test_edit_tanpa_kata_sandi_tidak_mengubah_kata_sandi(): void
    {
        $admin = $this->admin();
        $lain = User::where('email', 'aghar@damarpayung.test')->firstOrFail();

        $this->actingAs($admin)->put("/admin/accounts/{$lain->id}", [
            'name' => 'Aghar Baru',
            'email' => $lain->email,
            'phone' => '081234567890',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect('/admin/accounts');

        $lain->refresh();
        $this->assertSame('Aghar Baru', $lain->name);
        $this->assertTrue(Hash::check('password', $lain->password));
    }

    public function test_admin_bisa_menghapus_akun_lain(): void
    {
        $admin = $this->admin();
        $lain = User::where('email', 'gaudensius@damarpayung.test')->firstOrFail();

        $this->actingAs($admin)->delete("/admin/accounts/{$lain->id}");

        $this->assertDatabaseMissing('users', ['id' => $lain->id]);
        $this->assertSame(3, User::count());
    }

    public function test_admin_tidak_bisa_menghapus_akunnya_sendiri(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->delete("/admin/accounts/{$admin->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $admin->id]);
    }

    public function test_akun_non_admin_tidak_bisa_membuka_halaman_akun(): void
    {
        $this->admin();
        $customer = User::create([
            'name' => 'Pelanggan', 'email' => 'pelanggan@damarpayung.test',
            'password' => 'rahasia123', 'role' => 'customer',
        ]);

        $this->actingAs($customer)->get('/admin/accounts')->assertForbidden();
    }

    public function test_akun_non_admin_tidak_muncul_di_halaman_edit(): void
    {
        $admin = $this->admin();
        $customer = User::create([
            'name' => 'Pelanggan', 'email' => 'pelanggan@damarpayung.test',
            'password' => 'rahasia123', 'role' => 'customer',
        ]);

        $this->actingAs($admin)->get("/admin/accounts/{$customer->id}/edit")->assertNotFound();
    }
}
