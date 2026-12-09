<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::create([
            'name' => 'Admin Uji',
            'email' => 'admin-uji@damarpayung.test',
            'password' => 'password',
            'role' => 'admin',
            'phone' => '081234567890',
        ]);
    }

    private function curug(float $price = 10000): int
    {
        return DB::table('curugs')->insertGetId([
            'name' => 'Curug Uji '.uniqid(), 'slug' => 'curug-uji-'.uniqid(),
            'ticket_price' => $price, 'is_active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function paket(float $price = 150000): int
    {
        $attractionId = DB::table('attractions')->insertGetId([
            'name' => 'Wahana Uji', 'slug' => 'wahana-uji-'.uniqid(), 'is_active' => true,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        return DB::table('attraction_packages')->insertGetId([
            'attraction_id' => $attractionId, 'name' => 'Paket Uji', 'price' => $price,
            'created_at' => now(), 'updated_at' => now(),
        ]);
    }

    private function transaksi(string $type, array $override = []): Transaction
    {
        return Transaction::create($override + [
            'transaction_date' => now()->toDateString(),
            'visitor_count' => 2,
            'transaction_value' => 20000,
            'type' => $type,
            'curug_id' => $this->curug(),
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/admin/transactions')->assertRedirect('/login');
    }

    public function test_admin_melihat_daftar_transaksi(): void
    {
        $this->transaksi('loket');

        $this->actingAs($this->admin())->get('/admin/transactions')->assertOk();
    }

    public function test_nilai_transaksi_paket_dihitung_otomatis(): void
    {
        $this->actingAs($this->admin())->post('/admin/transactions', [
            'transaction_date' => now()->toDateString(),
            'item_type' => 'paket',
            'attraction_package_id' => $this->paket(150000),
            'visitor_count' => 3,
        ])->assertRedirect('/admin/transactions');

        $transaksi = Transaction::first();
        $this->assertSame('loket', $transaksi->type);
        $this->assertEquals(450000, $transaksi->transaction_value);
    }

    public function test_nilai_transaksi_tiket_curug_dihitung_otomatis(): void
    {
        $this->actingAs($this->admin())->post('/admin/transactions', [
            'transaction_date' => now()->toDateString(),
            'item_type' => 'tiket',
            'curug_id' => $this->curug(10000),
            'visitor_count' => 4,
        ])->assertRedirect('/admin/transactions');

        $this->assertEquals(40000, Transaction::first()->transaction_value);
    }

    public function test_tanggal_masa_depan_ditolak(): void
    {
        $this->actingAs($this->admin())->post('/admin/transactions', [
            'transaction_date' => now()->addDay()->toDateString(),
            'item_type' => 'tiket',
            'curug_id' => $this->curug(),
            'visitor_count' => 1,
        ])->assertSessionHasErrors('transaction_date');

        $this->assertSame(0, Transaction::count());
    }

    public function test_jumlah_pengunjung_harus_minimal_satu(): void
    {
        $this->actingAs($this->admin())->post('/admin/transactions', [
            'transaction_date' => now()->toDateString(),
            'item_type' => 'tiket',
            'curug_id' => $this->curug(),
            'visitor_count' => 0,
        ])->assertSessionHasErrors('visitor_count');
    }
}
