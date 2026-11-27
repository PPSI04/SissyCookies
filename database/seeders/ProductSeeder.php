<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

/**
 * DATA CONTOH untuk pengembangan lokal (nama, harga, dan deskripsi hanya ilustrasi,
 * bukan data asli Sissy Cookies). Dapat dijalankan berulang kali.
 */
class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'product_name' => 'Cookies',
                'category' => 'cookies',
                'availability_status' => 'available',
                'description' => 'Homemade dry cookies with a crunchy outside and a soft, crumbly inside. Packed in jars.',
                'variants' => [
                    // nama, harga, bobot kuota, tersedia
                    ['Choco Stick', 65000, 1, true],
                    ['Chunky Choco', 75000, 1, true],
                    ['Nastar', 70000, 1, true],
                    ['Putri Salju', 70000, 1, false],   // varian ditandai tidak tersedia
                ],
            ],
            [
                'product_name' => 'Brownies',
                'category' => 'brownies',
                'availability_status' => 'available',
                'description' => 'Fudgy brownies baked fresh to order. Sold per box.',
                'variants' => [
                    ['Original Brownies (box)', 55000, 1, true],
                    ['Almond Brownies (box)', 65000, 1, true],
                ],
            ],
            [
                'product_name' => 'Cake',
                'category' => 'cake',
                'availability_status' => 'unavailable',  // produk tidak tersedia
                'description' => 'Soft sponge cake. Currently not available.',
                'variants' => [
                    ['Pandan Cake', 60000, 1, true],
                ],
            ],
            [
                'product_name' => 'Hampers',
                'category' => 'cookies',
                'availability_status' => 'available',
                'description' => 'Gift hampers filled with assorted cookies. Quota weight equals the number of jars inside.',
                'variants' => [
                    ['Hamper - 2 jars', 150000, 2, true],
                    ['Hamper - 3 jars', 200000, 3, true],
                    ['Hamper - 4 jars', 250000, 4, true],
                ],
            ],
        ];

        foreach ($items as $item) {
            $product = Product::updateOrCreate(
                ['product_name' => $item['product_name']],
                [
                    'category' => $item['category'],
                    'availability_status' => $item['availability_status'],
                    'description' => $item['description'],
                ]
            );

            foreach ($item['variants'] as [$name, $price, $weight, $available]) {
                $product->variants()->updateOrCreate(
                    ['variant_name' => $name],
                    ['price' => $price, 'quota_weight' => $weight, 'is_available' => $available]
                );
            }
        }
    }
}
