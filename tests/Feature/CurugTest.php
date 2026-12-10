<?php

namespace Tests\Feature;

use App\Models\Curug;
use App\Models\User;
use App\Models\VisitQuota;
use Database\Seeders\CurugSeeder;
use Database\Seeders\SafetyInfoSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\VisitQuotaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CurugTest extends TestCase
{
    use RefreshDatabase;

    private function seedData(): void
    {
        $this->seed([
            UserSeeder::class,
            CurugSeeder::class,
            VisitQuotaSeeder::class,
            SafetyInfoSeeder::class,
        ]);
    }

    private function admin(): User
    {
        $this->seedData();

        return User::where('role', 'admin')->firstOrFail();
    }

    public function test_public_can_see_curug_list_and_detail(): void
    {
        $this->seedData();

        $this->get('/curug')->assertOk()->assertSee('Curug Tebela');
        $this->get('/curug/curug-tebela')->assertOk()->assertSee('Fasilitas');
    }

    public function test_guest_cannot_open_admin_curug(): void
    {
        $this->get('/admin/curugs')->assertRedirect('/login');
    }

    public function test_admin_can_create_curug_with_unique_slug(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/curugs', [
            'name' => 'Curug Uji', 'ticket_price' => 12000, 'is_active' => 1,
        ])->assertRedirect('/admin/curugs');

        $this->assertDatabaseHas('curugs', ['name' => 'Curug Uji', 'slug' => 'curug-uji']);
    }

    public function test_curug_requires_name_and_price(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->post('/admin/curugs', [])->assertSessionHasErrors(['name', 'ticket_price']);
    }

    public function test_quota_cannot_be_lower_than_used(): void
    {
        $admin = $this->admin();
        $curug = Curug::first();
        $date = now()->addDays(3)->toDateString();
        VisitQuota::updateOrCreate(['curug_id' => $curug->id, 'date' => $date], ['max_quota' => 50, 'used' => 30]);

        $this->actingAs($admin)->post("/admin/curugs/{$curug->id}/kuota", ['date' => $date, 'max_quota' => 10])
            ->assertSessionHasErrors('max_quota');
    }

    public function test_safety_page_shows_data(): void
    {
        $this->seedData();

        $this->get('/keselamatan')->assertOk()->assertSee('Imbauan');
    }
}