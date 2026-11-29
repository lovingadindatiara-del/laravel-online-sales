<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        // Data kategori
        DB::table('categories')->updateOrInsert(
            ['slug' => 'elektronik'],
            [
                'name' => 'Elektronik',
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );

        $categoryId = DB::table('categories')
            ->where('slug', 'elektronik')
            ->value('id');

        // Data produk
        $products = [
            [
                'sku' => 'PRD001',
                'name' => 'Laptop Lenovo',
                'slug' => 'laptop-lenovo',
                'description' => 'Laptop untuk kebutuhan sehari-hari.',
                'price' => 7500000,
                'stock' => 5,
            ],
            [
                'sku' => 'PRD002',
                'name' => 'Mouse Wireless',
                'slug' => 'mouse-wireless',
                'description' => 'Mouse wireless untuk komputer.',
                'price' => 150000,
                'stock' => 24,
            ],
        ];

        foreach ($products as $product) {
            DB::table('products')->updateOrInsert(
                ['sku' => $product['sku']],
                [
                    'category_id' => $categoryId,
                    'name' => $product['name'],
                    'slug' => $product['slug'],
                    'description' => $product['description'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'image' => null,
                    'is_active' => true,
                    'updated_at' => $now,
                    'created_at' => $now,
                ]
            );
        }

        // Data layanan pengiriman
        DB::table('shipping_services')->updateOrInsert(
            [
                'courier' => 'JNE',
                'service' => 'REG',
            ],
            [
                'eta' => '2-3 hari',
                'cost' => 15000,
                'is_active' => true,
                'updated_at' => $now,
                'created_at' => $now,
            ]
        );
    }
}
