<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate([
            'email' => 'admin@example.com'
        ], [
            'name' => 'Admin',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::updateOrCreate([
            'email' => 'warehouse@example.com'
        ], [
            'name' => 'Gudang/Kasir',
            'password' => Hash::make('password'),
            'role' => 'warehouse',
        ]);

        Product::updateOrCreate(['sku' => 'P-001'], ['name' => 'Pensil', 'description' => 'Pensil 2B', 'quantity' => 100, 'price' => 1500]);
        Product::updateOrCreate(['sku' => 'P-002'], ['name' => 'Buku Tulis', 'description' => 'Buku 100 halaman', 'quantity' => 50, 'price' => 2500]);
        // Additional products
        Product::updateOrCreate(['sku' => 'P-003'], ['name' => 'Pulpen Hitam', 'description' => 'Pulpen tinta hitam', 'quantity' => 200, 'price' => 2000]);
        Product::updateOrCreate(['sku' => 'P-004'], ['name' => 'Pulpen Biru', 'description' => 'Pulpen tinta biru', 'quantity' => 180, 'price' => 2000]);
        Product::updateOrCreate(['sku' => 'P-005'], ['name' => 'Penghapus', 'description' => 'Penghapus karet', 'quantity' => 120, 'price' => 1000]);
        Product::updateOrCreate(['sku' => 'P-006'], ['name' => 'Penggaris 30cm', 'description' => 'Penggaris plastik 30cm', 'quantity' => 90, 'price' => 3000]);
        Product::updateOrCreate(['sku' => 'P-007'], ['name' => 'Spidol', 'description' => 'Spidol permanen', 'quantity' => 150, 'price' => 3500]);
        Product::updateOrCreate(['sku' => 'P-008'], ['name' => 'Stapler', 'description' => 'Stapler sedang', 'quantity' => 40, 'price' => 15000]);
        Product::updateOrCreate(['sku' => 'P-009'], ['name' => 'Kertas A4', 'description' => 'Isi 100 lembar', 'quantity' => 300, 'price' => 40000]);
        Product::updateOrCreate(['sku' => 'P-010'], ['name' => 'Map File', 'description' => 'Map plastik', 'quantity' => 75, 'price' => 5000]);
        Product::updateOrCreate(['sku' => 'P-011'], ['name' => 'Buku Agenda', 'description' => 'Buku agenda harian', 'quantity' => 60, 'price' => 12000]);
        Product::updateOrCreate(['sku' => 'P-012'], ['name' => 'Kertas HVS', 'description' => 'Kertas HVS A4 isi 500', 'quantity' => 20, 'price' => 150000]);
    }
}
