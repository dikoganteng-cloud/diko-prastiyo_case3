<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'Kemeja Linen', 'sku' => 'PAK-001', 'category' => 'Pakaian', 'price' => 189000, 'stock' => 18, 'description' => 'Kemeja linen nyaman untuk aktivitas harian.'],
            ['name' => 'Tas Kanvas Urban', 'sku' => 'AKS-002', 'category' => 'Aksesori', 'price' => 129000, 'stock' => 12, 'description' => 'Tas kanvas praktis dengan kompartemen luas.'],
            ['name' => 'Botol Minum Termal', 'sku' => 'RUM-003', 'category' => 'Rumah & Gaya Hidup', 'price' => 95000, 'stock' => 4, 'description' => 'Botol minum berbahan stainless steel.'],
            ['name' => 'Headphone Nirkabel', 'sku' => 'ELK-004', 'category' => 'Elektronik', 'price' => 349000, 'stock' => 7, 'description' => 'Headphone ringan untuk menemani perjalanan.'],
            ['name' => 'Dompet Kulit Minimalis', 'sku' => 'AKS-005', 'category' => 'Aksesori', 'price' => 159000, 'stock' => 0, 'description' => 'Dompet ringkas dengan beberapa slot kartu.'],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(['sku' => $product['sku']], $product);
        }
    }
}
