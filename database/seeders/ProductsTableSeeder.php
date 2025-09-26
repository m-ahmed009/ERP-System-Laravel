<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductsTableSeeder extends Seeder
{
    public function run(): void
    {
        Product::insert([
            [
                'name'             => 'soap',
                'sku'              => '1122',
                'category'         => 'cosmetics',
                'price'            => 10.99,
                'quantity'         => 0,
                'tax_percent'      => 12.99,
                'discount_percent' => 10.99,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'name'             => 'shampoo',
                'sku'              => '1133',
                'category'         => 'cosmetics',
                'price'            => 15.99,
                'quantity'         => 0,
                'tax_percent'      => 14.99,
                'discount_percent' => 12.99,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'name'             => 'bag',
                'sku'              => '1144',
                'category'         => 'sports',
                'price'            => 20.99,
                'quantity'         => 0,
                'tax_percent'      => 14.99,
                'discount_percent' => 11.99,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'name'             => 'bag',
                'sku'              => '1155',
                'category'         => 'sports',
                'price'            => 30.99,
                'quantity'         => 0,
                'tax_percent'      => 15.99,
                'discount_percent' => 18.99,
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);
    }

}
