<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ USER (aman, tidak duplicate)
        $admin = User::firstOrCreate(
            ['email' => 'admin@dqmart.com'],
            [
                'name' => 'Admin Walsan',
                'password' => bcrypt('password123'),
                'role' => 'admin',
                'is_active' => true
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelanggan@dqmart.com'],
            [
                'name' => 'Pelanggan Demo',
                'password' => bcrypt('password123'),
                'role' => 'user',
                'is_active' => true
            ]
        );

        // ✅ CATEGORY PRODUCT
        $prodKats = ['Beras & Sembako', 'Minyak & Lemak', 'Minuman', 'Snack & Makanan', 'Perawatan Diri', 'Kebersihan Rumah'];
        foreach ($prodKats as $n) {
            Category::firstOrCreate(
                ['slug' => Str::slug($n)],
                [
                    'name' => $n,
                    'type' => 'product'
                ]
            );
        }

        // ✅ CATEGORY ARTICLE
        $artKats = ['Promo & Penawaran', 'Tips Belanja', 'Berita DQMART'];
        foreach ($artKats as $n) {
            Category::firstOrCreate(
                ['slug' => Str::slug($n)],
                [
                    'name' => $n,
                    'type' => 'article'
                ]
            );
        }

        // Ambil kategori
        $beras  = Category::where('slug', 'beras-sembako')->first();
        $minyak = Category::where('slug', 'minyak-lemak')->first();
        $minum  = Category::where('slug', 'minuman')->first();

        // ✅ PRODUCTS (aman)
        $products = [
            ['name' => 'Beras Premium 5kg',       'price' => 72000, 'stock' => 150, 'unit' => 'karung', 'category_id' => $beras->id],
            ['name' => 'Beras Medium 10kg',       'price' => 130000, 'stock' => 80, 'unit' => 'karung', 'category_id' => $beras->id],
            ['name' => 'Gula Pasir 1kg',          'price' => 14500, 'stock' => 200, 'unit' => 'kg',     'category_id' => $beras->id],
            ['name' => 'Minyak Goreng Fortune 2L', 'price' => 35000, 'stock' => 120, 'unit' => 'botol',  'category_id' => $minyak->id],
            ['name' => 'Minyak Goreng Bimoli 1L', 'price' => 19000, 'stock' => 90,  'unit' => 'botol',  'category_id' => $minyak->id],
            ['name' => 'Air Mineral Aqua 600ml',  'price' => 3500,  'stock' => 500, 'unit' => 'botol',  'category_id' => $minum->id],
            ['name' => 'Teh Botol Sosro 350ml',   'price' => 5000,  'stock' => 300, 'unit' => 'botol',  'category_id' => $minum->id],
            ['name' => 'Kopi Kapal Api 165gr',    'price' => 18000, 'stock' => 100, 'unit' => 'pack',   'category_id' => $minum->id],
        ];

        foreach ($products as $p) {
            Product::firstOrCreate(
                ['slug' => Str::slug($p['name'])],
                array_merge($p, ['is_active' => true])
            );
        }

        // Ambil kategori artikel
        $promo = Category::where('slug', 'promo-penawaran')->first();

        // ✅ ARTICLES (aman)
        Article::firstOrCreate(
            ['slug' => 'promo-akhir-bulan-diskon-sembako'],
            [
                'user_id' => $admin->id,
                'category_id' => $promo->id,
                'title' => 'Promo Akhir Bulan: Diskon Besar Sembako!',
                'body' => '<p>Dapatkan penawaran spesial akhir bulan ini di DQMART OMI. Berbagai produk sembako hadir dengan harga terbaik.</p><p>Promo berlaku untuk pembelian minimum Rp 100.000.</p>',
                'excerpt' => 'Penawaran spesial akhir bulan dengan harga terbaik di DQMART OMI.',
                'status' => 'published',
                'published_at' => now()
            ]
        );

        Article::firstOrCreate(
            ['slug' => 'katalog-produk-dqmart-tersedia-online'],
            [
                'user_id' => $admin->id,
                'category_id' => $promo->id,
                'title' => 'Katalog Produk DQMART Kini Tersedia Online',
                'body' => '<p>Kini Anda dapat melihat seluruh katalog produk DQMART secara online. Tidak perlu lagi menanyakan ketersediaan stok secara manual.</p>',
                'excerpt' => 'Katalog produk DQMART kini tersedia online, update harga setiap hari.',
                'status' => 'published',
                'published_at' => now()->subDay()
            ]
        );
    }
}