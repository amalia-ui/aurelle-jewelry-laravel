<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@aurelle.test'],
            ['name' => 'Admin Aurelle', 'password' => 'admin123']
        );

        User::firstOrCreate(
            ['email' => 'staff@aurelle.test'],
            ['name' => 'Staff Butik', 'password' => 'staff123']
        );
        $categories = [
            ['name' => 'Cincin', 'description' => 'Koleksi cincin pilihan'],
            ['name' => 'Kalung', 'description' => 'Kalung elegan untuk berbagai acara'],
            ['name' => 'Gelang', 'description' => 'Gelang dengan desain anggun'],
            ['name' => 'Anting', 'description' => 'Koleksi anting premium'],
            ['name' => 'Perhiasan Lainnya', 'description' => 'Aksesori dan perhiasan pilihan'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }

        $aurora = Supplier::firstOrCreate(
            ['name' => 'Aurora Jewelry Supply'],
            ['phone' => '081234567890', 'email' => 'aurora@example.com', 'address' => 'Banda Aceh']
        );

        $golden = Supplier::firstOrCreate(
            ['name' => 'Golden Pearl Co.'],
            ['phone' => '081298765432', 'email' => 'golden@example.com', 'address' => 'Medan']
        );

        $cincin = Category::where('name', 'Cincin')->first();
        $kalung = Category::where('name', 'Kalung')->first();
        $gelang = Category::where('name', 'Gelang')->first();
        $anting = Category::where('name', 'Anting')->first();

        $products = [
            [
                'sku' => 'AUR-R001',
                'name' => 'Blush Pearl Ring',
                'category_id' => $cincin->id,
                'description' => 'Cincin elegan dengan detail mutiara.',
                'price' => 425000,
                'stock' => 12,
                'minimum_stock' => 3,
                'supplier_id' => $aurora->id,
            ],
            [
                'sku' => 'AUR-N001',
                'name' => 'Rose Glow Necklace',
                'category_id' => $kalung->id,
                'description' => 'Kalung minimalis bernuansa rose gold.',
                'price' => 590000,
                'stock' => 8,
                'minimum_stock' => 3,
                'supplier_id' => $golden->id,
            ],
            [
                'sku' => 'AUR-B001',
                'name' => 'Golden Grace Bracelet',
                'category_id' => $gelang->id,
                'description' => 'Gelang manis untuk tampilan sehari-hari.',
                'price' => 375000,
                'stock' => 2,
                'minimum_stock' => 3,
                'supplier_id' => $aurora->id,
            ],
            [
                'sku' => 'AUR-E001',
                'name' => 'Pearl Drop Earrings',
                'category_id' => $anting->id,
                'description' => 'Anting mutiara dengan tampilan klasik.',
                'price' => 310000,
                'stock' => 15,
                'minimum_stock' => 4,
                'supplier_id' => $golden->id,
            ],
        ];

        foreach ($products as $item) {
            $supplierId = $item['supplier_id'];
            unset($item['supplier_id']);

            $product = Product::firstOrCreate(['sku' => $item['sku']], $item);
            $product->suppliers()->syncWithoutDetaching([$supplierId]);
        }
    }
}
