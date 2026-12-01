<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FruitStoreSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $parentCategories = [
            ['name' => 'Trái cây Việt Nam', 'slug' => 'trai-cay-viet-nam', 'description' => 'Trái cây tươi từ các vùng trồng trong nước.'],
            ['name' => 'Trái cây nhập khẩu', 'slug' => 'trai-cay-nhap-khau', 'description' => 'Trái cây tuyển chọn từ các quốc gia.'],
            ['name' => 'Trái cây theo mùa', 'slug' => 'trai-cay-theo-mua', 'description' => 'Các loại trái cây theo mùa vụ.'],
        ];

        foreach ($parentCategories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [...$category, 'parent_id' => null, 'is_active' => true, 'sort_order' => 0, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        $parentIds = DB::table('categories')->pluck('id', 'slug');
        $childCategories = [
            ['name' => 'Cam và quýt', 'slug' => 'cam-quyt', 'parent_slug' => 'trai-cay-viet-nam'],
            ['name' => 'Xoài', 'slug' => 'xoai', 'parent_slug' => 'trai-cay-viet-nam'],
            ['name' => 'Bưởi', 'slug' => 'buoi', 'parent_slug' => 'trai-cay-viet-nam'],
            ['name' => 'Táo', 'slug' => 'tao', 'parent_slug' => 'trai-cay-nhap-khau'],
            ['name' => 'Nho', 'slug' => 'nho', 'parent_slug' => 'trai-cay-nhap-khau'],
            ['name' => 'Kiwi', 'slug' => 'kiwi', 'parent_slug' => 'trai-cay-nhap-khau'],
            ['name' => 'Trái cây mùa hè', 'slug' => 'trai-cay-mua-he', 'parent_slug' => 'trai-cay-theo-mua'],
        ];

        foreach ($childCategories as $category) {
            $parentId = $parentIds[$category['parent_slug']];
            unset($category['parent_slug']);
            DB::table('categories')->updateOrInsert(
                ['slug' => $category['slug']],
                [...$category, 'parent_id' => $parentId, 'is_active' => true, 'sort_order' => 0, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        $brands = [
            ['name' => 'Vườn Nhà Mình', 'slug' => 'vuon-nha-minh'],
            ['name' => 'Mekong Farm', 'slug' => 'mekong-farm'],
            ['name' => 'Dalat Fruits', 'slug' => 'dalat-fruits'],
            ['name' => 'SunGold', 'slug' => 'sungold'],
            ['name' => 'Green Valley', 'slug' => 'green-valley'],
        ];

        foreach ($brands as $brand) {
            DB::table('brands')->updateOrInsert(
                ['slug' => $brand['slug']],
                [...$brand, 'is_active' => true, 'updated_at' => $now, 'created_at' => $now],
            );
        }

        $brandIds = DB::table('brands')->pluck('id', 'slug');
        $categoryIds = DB::table('categories')->pluck('id', 'slug');

        $products = [
            ['category' => 'cam-quyt', 'brand' => 'mekong-farm', 'name' => 'Cam sành Vĩnh Long', 'slug' => 'cam-sanh-vinh-long', 'sku' => 'FR-CAM-001', 'price' => 32000, 'sale_price' => 29000, 'unit' => 'kg', 'origin' => 'Vĩnh Long', 'stock' => 50],
            ['category' => 'cam-quyt', 'brand' => 'mekong-farm', 'name' => 'Quýt đường Cái Bè', 'slug' => 'quyt-duong-cai-be', 'sku' => 'FR-QUIT-001', 'price' => 42000, 'sale_price' => null, 'unit' => 'kg', 'origin' => 'Tiền Giang', 'stock' => 35],
            ['category' => 'xoai', 'brand' => 'vuon-nha-minh', 'name' => 'Xoài cát Hòa Lộc', 'slug' => 'xoai-cat-hoa-loc', 'sku' => 'FR-XOAI-001', 'price' => 65000, 'sale_price' => 59000, 'unit' => 'kg', 'origin' => 'Tiền Giang', 'stock' => 30],
            ['category' => 'xoai', 'brand' => 'vuon-nha-minh', 'name' => 'Xoài keo chín cây', 'slug' => 'xoai-keo-chin-cay', 'sku' => 'FR-XOAI-002', 'price' => 38000, 'sale_price' => null, 'unit' => 'kg', 'origin' => 'An Giang', 'stock' => 45],
            ['category' => 'buoi', 'brand' => 'mekong-farm', 'name' => 'Bưởi da xanh Bến Tre', 'slug' => 'buoi-da-xanh-ben-tre', 'sku' => 'FR-BUOI-001', 'price' => 48000, 'sale_price' => null, 'unit' => 'quả', 'origin' => 'Bến Tre', 'stock' => 25],
            ['category' => 'tao', 'brand' => 'sungold', 'name' => 'Táo Fuji Nhật Bản', 'slug' => 'tao-fuji-nhat-ban', 'sku' => 'FR-TAO-001', 'price' => 89000, 'sale_price' => 85000, 'unit' => 'kg', 'origin' => 'Nhật Bản', 'stock' => 40],
            ['category' => 'tao', 'brand' => 'green-valley', 'name' => 'Táo Envy New Zealand', 'slug' => 'tao-envy-new-zealand', 'sku' => 'FR-TAO-002', 'price' => 155000, 'sale_price' => null, 'unit' => 'kg', 'origin' => 'New Zealand', 'stock' => 20],
            ['category' => 'nho', 'brand' => 'sungold', 'name' => 'Nho xanh không hạt', 'slug' => 'nho-xanh-khong-hat', 'sku' => 'FR-NHO-001', 'price' => 125000, 'sale_price' => 115000, 'unit' => 'kg', 'origin' => 'Úc', 'stock' => 18],
            ['category' => 'kiwi', 'brand' => 'green-valley', 'name' => 'Kiwi vàng Zespri', 'slug' => 'kiwi-vang-zespri', 'sku' => 'FR-KIWI-001', 'price' => 169000, 'sale_price' => null, 'unit' => 'hộp', 'origin' => 'New Zealand', 'stock' => 15],
            ['category' => 'trai-cay-mua-he', 'brand' => 'dalat-fruits', 'name' => 'Vải thiều Lục Ngạn', 'slug' => 'vai-thieu-luc-ngan', 'sku' => 'FR-VAI-001', 'price' => 59000, 'sale_price' => 55000, 'unit' => 'kg', 'origin' => 'Bắc Giang', 'stock' => 28],
        ];

        foreach ($products as $product) {
            $categoryId = $categoryIds[$product['category']];
            $brandId = $brandIds[$product['brand']];
            unset($product['category'], $product['brand']);
            DB::table('products')->updateOrInsert(
                ['sku' => $product['sku']],
                [...$product, 'category_id' => $categoryId, 'brand_id' => $brandId, 'is_active' => true, 'is_featured' => false, 'updated_at' => $now, 'created_at' => $now],
            );
        }
    }
}
