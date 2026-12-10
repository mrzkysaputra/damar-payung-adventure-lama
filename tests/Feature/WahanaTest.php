<?php

namespace Tests\Feature;

use App\Models\Attraction;
use App\Models\AttractionPackage;
use App\Models\Client;
use App\Models\ContactInfo;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WahanaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function createAttractionWithPackage(array $attractionAttrs = [], array $packageAttrs = []): array
    {
        $name = $attractionAttrs['name'] ?? 'River Tubing';

        $attraction = Attraction::create(array_merge([
            'name' => $name,
            'slug' => \Illuminate\Support\Str::slug($name).'-'.uniqid(),
            'description' => 'Deskripsi wahana.',
            'is_active' => true,
        ], $attractionAttrs));

        $package = $attraction->packages()->create(array_merge([
            'name' => 'Paket Standar',
            'price' => 100000,
            'duration' => '2 jam',
            'description' => 'Deskripsi paket.',
        ], $packageAttrs));

        return [$attraction, $package];
    }

    public function test_membuat_wahana_wajib_menyertakan_paket_pertama(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)
            ->post(route('admin.attractions.store'), [
                'name' => 'Canyoning Curug',
                'is_active' => 1,
            ])
            ->assertSessionHasErrors(['package_name', 'package_price']);

        $this->actingAs($admin)
            ->post(route('admin.attractions.store'), [
                'name' => 'Canyoning Curug',
                'description' => 'Susur sungai dan air terjun.',
                'is_active' => 1,
                'package_name' => 'Paket Reguler',
                'package_price' => 150000,
            ])
            ->assertRedirect(route('admin.attractions.index'));

        $attraction = Attraction::where('name', 'Canyoning Curug')->first();
        $this->assertNotNull($attraction);
        $this->assertCount(1, $attraction->packages);
        $this->assertSame('Paket Reguler', $attraction->packages->first()->name);
    }

    public function test_paket_terakhir_tidak_dapat_dihapus(): void
    {
        $admin = $this->admin();
        [, $package] = $this->createAttractionWithPackage();

        $this->actingAs($admin)
            ->delete(route('admin.packages.destroy', $package))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('attraction_packages', ['id' => $package->id]);
    }

    public function test_wahana_dengan_riwayat_transaksi_dinonaktifkan_bukan_dihapus(): void
    {
        $admin = $this->admin();
        [$attraction, $package] = $this->createAttractionWithPackage(['is_active' => true]);

        Transaction::create([
            'attraction_package_id' => $package->id,
            'status' => 'confirmed',
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.attractions.destroy', $attraction));

        $this->assertDatabaseHas('attractions', [
            'id' => $attraction->id,
            'is_active' => false,
        ]);
    }

    public function test_halaman_publik_wahana_dan_kontak_dapat_diakses_tanpa_login(): void
    {
        [$attraction] = $this->createAttractionWithPackage(
            ['name' => 'Jeep Adventure', 'is_active' => true],
            ['price' => 250000]
        );

        ContactInfo::create([
            'whatsapp' => '6281234567890',
            'email' => 'info@damarpayung.test',
        ]);

        Client::create([
            'name' => 'Komunitas Alam',
            'type' => 'komunitas',
        ]);

        $this->get(route('wahana.index'))->assertOk()->assertSee($attraction->name);
        $this->get(route('wahana.show', $attraction))->assertOk()->assertSee('Booking via WhatsApp');
        $this->get(route('contact'))->assertOk()->assertSee('6281234567890')->assertSee('Komunitas Alam');
    }
}