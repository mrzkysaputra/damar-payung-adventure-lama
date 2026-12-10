<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CurugSeeder extends Seeder
{
    public function run(): void
    {
        // Harga contoh. Ganti dengan harga asli dari pengelola.
        $curugs = [
            ['Curug Tebela', 15000, 'Toilet, mushola, area parkir, warung'],
            ['Curug Gede', 15000, 'Toilet, mushola, area parkir, gazebo'],
            ['Kedung Nila', 10000, 'Area parkir, gazebo'],
            ['Kedung Sapi', 10000, 'Area parkir, warung'],
            ['Delik Batu Entep', 10000, 'Area parkir, toilet'],
        ];

        foreach ($curugs as [$name, $price, $facilities]) {
            DB::table('curugs')->insert([
                'name' => $name,
                'slug' => Str::slug($name),
                'description' => "Wisata alam $name di kawasan lereng Gunung Slamet, Desa Kotayasa.",
                'facilities' => $facilities,
                'ticket_price' => $price,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
