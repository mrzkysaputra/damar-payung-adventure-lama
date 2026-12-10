<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SafetyInfoSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['Jalur menuju curug', 'Jalur berupa jalan setapak dan dapat licin saat hujan. Gunakan alas kaki anti slip.', 'jalur'],
            ['Imbauan saat hujan', 'Hindari area sungai saat hujan karena debit air dapat naik tiba-tiba.', 'imbauan'],
            ['Imbauan wahana', 'Wajib memakai perlengkapan keselamatan dan mengikuti arahan pemandu.', 'imbauan'],
        ];

        foreach ($rows as [$title, $content, $type]) {
            DB::table('safety_infos')->insert([
                'title' => $title,
                'content' => $content,
                'type' => $type,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
