<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admins = [
            ['name' => 'Aaspina', 'email' => 'aaspina@damarpayung.test'],
            ['name' => 'Aghar Muzanni', 'email' => 'aghar@damarpayung.test'],
            ['name' => 'Gaudensius', 'email' => 'gaudensius@damarpayung.test'],
            ['name' => 'Rizky Saputra', 'email' => 'rizky@damarpayung.test'],
        ];

        foreach ($admins as $i => $a) {
            DB::table('users')->insert([
                'name' => $a['name'],
                'email' => $a['email'],
                'password' => Hash::make('password'),   // hanya untuk development
                'role' => 'admin',
                'phone' => '08123456780' . $i,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
