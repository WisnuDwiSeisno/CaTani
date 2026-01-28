<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockMovementSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $types = ['in', 'out'];

        // Ambil semua user_id dan product_id
        $userIds = DB::table('users')->pluck('id')->toArray();
        $productIds = DB::table('products')->pluck('id')->toArray();

        if (empty($userIds) || empty($productIds)) {
            $this->command->info("Tidak ada user atau produk, seeding dibatalkan.");
            return;
        }

        for ($i = 1; $i <= 50; $i++) { // misal buat 50 data
            $type = $types[array_rand($types)];
            $quantity = rand(1, 20);

            DB::table('stock_movements')->insert([
                'user_id' => $userIds[array_rand($userIds)],
                'product_id' => $productIds[array_rand($productIds)],
                'type' => $type,
                'quantity' => $quantity,
                'note' => $type === 'out' ? 'Penjualan produk' : 'Restock produk',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
