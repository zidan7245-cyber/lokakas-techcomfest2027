<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Login Owner / Admin (hanya 1 akun admin, kredensial dibaca dari .env)
        $adminEmail = env('ADMIN_EMAIL', 'admin@lokakas.com');
        $adminData = [
            'name' => env('ADMIN_NAME', 'Jidan'),
            'email' => $adminEmail,
            'password' => Hash::make(env('ADMIN_PASSWORD', 'admin123')),
            'role' => User::ROLE_ADMIN,
        ];

        $existingAdmin = User::where('role', User::ROLE_ADMIN)->first();
        if ($existingAdmin) {
            $existingAdmin->update($adminData);
        } else {
            User::updateOrCreate(['email' => $adminEmail], $adminData);
        }

        // 2. Kategori Produk
        $tshirt = Category::firstOrCreate(['slug' => 't-shirts'], ['name' => 'T-Shirts']);
        $outerwear = Category::firstOrCreate(['slug' => 'outerwear'], ['name' => 'Outerwear']);
        $pants = Category::firstOrCreate(['slug' => 'pants'], ['name' => 'Pants']);
        $accessories = Category::firstOrCreate(['slug' => 'accessories'], ['name' => 'Accessories']);

        // 3. 7 Produk Awal Streetwear Gen Z dengan foto produk
        $products = [
            [
                'category_id' => $tshirt->id,
                'name' => 'DEEPWAVE "Urban Core" Boxy Tee — Washed Charcoal',
                'description' => 'Kaos oversized potongan boxy fit bahan cotton combed 24s heavyweight dengan sablon grafis cyber-streetwear.',
                'cost_price' => 65000,
                'selling_price' => 139000,
                'stock' => 40,
                'image' => 'products/tee.jpg',
            ],
            [
                'category_id' => $outerwear->id,
                'name' => 'LOCAL CORE Heavyweight Hoodie — Vintage Ash',
                'description' => 'Hoodie fleece 330gsm efek vintage wash dengan bordir grafis retro dan saku kangguru.',
                'cost_price' => 125000,
                'selling_price' => 259000,
                'stock' => 15,
                'image' => 'products/hoodie.jpg',
            ],
            [
                'category_id' => $outerwear->id,
                'name' => 'Midnight Club Varsity Jacket — Jet Black',
                'description' => 'Jaket varsity bahan wool-blend fleece tebal dengan lengan kulit sintetis matte dan rib bergaris.',
                'cost_price' => 165000,
                'selling_price' => 349000,
                'stock' => 12,
                'image' => 'products/varsity.jpg',
            ],
            [
                'category_id' => $pants->id,
                'name' => 'Nomad Utility Cargo Pants — Earth Olive',
                'description' => 'Celana cargo loose-fit bahan cotton canvas tebal dengan multi-pocket dan ankle adjuster.',
                'cost_price' => 110000,
                'selling_price' => 219000,
                'stock' => 25,
                'image' => 'products/cargo.jpg',
            ],
            [
                'category_id' => $pants->id,
                'name' => 'Raw 13oz Baggy Denim — Dark Indigo',
                'description' => 'Celana jeans potongan baggy wide-leg bahan denim 13oz warna dark indigo wash.',
                'cost_price' => 130000,
                'selling_price' => 269000,
                'stock' => 18,
                'image' => 'products/denim.jpg',
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Tactical Ripstop Sling Bag — Matte Black',
                'description' => 'Tas selempang streetwear bahan nilon ripstop tahan air dengan buckle matte black.',
                'cost_price' => 75000,
                'selling_price' => 159000,
                'stock' => 20,
                'image' => 'products/slingbag.jpg',
            ],
            [
                'category_id' => $accessories->id,
                'name' => 'Faded Daily Dad Cap — Smoked Grey',
                'description' => 'Topi dad cap bahan brushed cotton twill dengan efek vintage washed warna abu arang.',
                'cost_price' => 35000,
                'selling_price' => 89000,
                'stock' => 30,
                'image' => 'products/cap.jpg',
            ],
        ];

        foreach ($products as $item) {
            Product::updateOrCreate(['name' => $item['name']], $item);
        }
    }
}
