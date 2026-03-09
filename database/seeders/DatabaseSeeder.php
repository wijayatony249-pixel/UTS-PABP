<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->updateOrInsert(
            ['email' => 'admin@kafe.local'],
            [
                'name' => 'Admin Kopi Kita',
                'password' => Hash::make('password123'),
            ]
        );

        $categories = ['Kopi', 'Teh', 'Makanan', 'Snack'];

        foreach ($categories as $name) {
            DB::table('kategori_menu')->updateOrInsert(['nama' => $name], ['nama' => $name]);
        }

        DB::table('meja')->updateOrInsert(
            ['kode' => 'A1'],
            ['kapasitas' => 4, 'status' => 'kosong']
        );
        DB::table('meja')->updateOrInsert(
            ['kode' => 'A2'],
            ['kapasitas' => 2, 'status' => 'reservasi']
        );
    }
}
