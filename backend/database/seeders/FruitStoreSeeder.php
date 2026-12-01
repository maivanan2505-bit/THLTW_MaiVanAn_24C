<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FruitStoreSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $categories = [
            ['name' => 'Trái cây Việt Nam', 'slug' => 'trai-cay-viet-nam'],
            ['name' => 'Trái cây nhập khẩu', 'slug' => 'trai-cay-nhap-khau'],
            ['name' => 'Trái cây theo mùa', 'slug' => 'trai-cay-theo-mua'],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        $brand = ['name' => 'Vườn Nhà Mình', 'slug' => 'vuon-nha-minh'];
        DB::table('brands')->updateOrInsert(
            ['slug' => $brand['slug']],
            [...$brand, 'is_active' => true, 'updated_at' => $now, 'created_at' => $now],
        );

        $brandId = DB::table('brands')->where('slug', $brand['slug'])->value('id');
        $localCategoryId = DB::table('categories')->where('slug', 'trai-cay-viet-nam')->value('id');
        $importedCategoryId = DB::table('categories')->where('slug', 'trai-cay-nhap-khau')->value('id');

        $products = [
            ['category_id' => $localCategoryId, 'name' => 'Cam sành', 'slug' => 'cam-sanh', 'sku' => 'FR-CAM-001', 'price' => 32000, 'unit' => 'kg', 'origin' => 'Vĩnh Long', 'stock' => 50],
            ['category_id' => $localCategoryId, 'name' => 'Xoài cát Hòa Lộc', 'slug' => 'xoai-cat-hoa-loc', 'sku' => 'FR-XOAI-001', 'price' => 65000, 'unit' => 'kg', 'origin' => 'Tiền Giang', 'stock' => 30],
            ['category_id' => $localCategoryId, 'name' => 'Bưởi da xanh', 'slug' => 'buoi-da-xanh', 'sku' => 'FR-BUOI-001', 'price' => 48000, 'unit' => 'quả', 'origin' => 'Bến Tre', 'stock' => 25],
            ['category_id' => $importedCategoryId, 'name' => 'Táo Fuji', 'slug' => 'tao-fuji', 'sku' => 'FR-TAO-001', 'price' => 89000, 'unit' => 'kg', 'origin' => 'Nhật Bản', 'stock' => 40],
        ];

        foreach ($products as $product) {
            DB::table('products')->updateOrInsert(
                ['sku' => $product['sku']],
                [...$product, 'brand_id' => $brandId, 'is_active' => true, 'is_featured' => false, 'updated_at' => $now, 'created_at' => $now],
            );
        }
    }
}
