<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VisitQuotaSeeder extends Seeder
{
    public function run(): void
    {
        // Kuota 30 hari ke depan untuk setiap curug.
        foreach (DB::table('curugs')->pluck('id') as $curugId) {
            for ($d = 0; $d < 30; $d++) {
                DB::table('visit_quotas')->insert([
                    'curug_id' => $curugId,
                    'date' => now()->addDays($d)->toDateString(),
                    'max_quota' => 200,
                    'used' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
