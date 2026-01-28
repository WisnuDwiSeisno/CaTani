<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['sayur', 'buah'];

        for ($i = 1; $i <= 25; $i++) {
            DB::table('products')->insert([
                'user_id' => "1", // sesuaikan dengan jumlah user di tabel users
                'name' => 'Produk ' . $i, // bisa juga menggunakan faker
                'type' => $types[array_rand($types)],
                'stock' => rand(0, 100),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
