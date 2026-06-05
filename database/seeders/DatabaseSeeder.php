<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\Rule;
use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@tiramku.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Buyer user
        User::create([
            'name' => 'Petani Bejalen',
            'email' => 'user@tiramku.com',
            'password' => Hash::make('password'),
            'role' => 'user',
        ]);

        // Categories
        $cat1 = Category::create(['name' => 'Baglog Siap Tumbuh', 'description' => 'Baglog yang sudah miselium penuh']);
        $cat2 = Category::create(['name' => 'Bibit Jamur', 'description' => 'Bibit F2 Jamur Tiram']);

        // Products
        Product::create([
            'category_id' => $cat1->id,
            'name' => 'Baglog Jamur Tiram Putih',
            'description' => 'Baglog ukuran 18x35, berat 1.2kg, siap tumbuh dalam 1 minggu.',
            'price' => 2500,
            'stock' => 500,
            'paket' => 100,
            'image' => 'products/product_baglog.png',
        ]);

        // Articles
        Article::create([
            'title' => 'Panduan Pemilihan Lokasi Kumbung',
            'content' => 'Lokasi kumbung yang baik adalah yang tidak terkena sinar matahari secara langsung, memiliki sirkulasi udara yang baik, dan jauh dari sumber kontaminasi seperti tempat sampah atau kandang ternak.',
            'image' => 'articles/article_kumbung.png',
        ]);

        Article::create([
            'title' => 'Teknik Penyiraman Baglog yang Benar',
            'content' => 'Gunakan nozzle yang halus agar air tidak langsung mengenai jamur muda (pinhead) yang dapat menyebabkan pembusukan. Siram secukupnya untuk menjaga kelembapan udara di sekitar baglog.',
            'image' => 'articles/article_watering.png',
        ]);

        Article::create([
            'title' => 'Mengenal Hama dan Penyakit Jamur Tiram',
            'content' => 'Hama yang sering menyerang antara lain lalat, tungau, dan ulat. Penyakit yang sering muncul adalah jamur hijau (Trichoderma) yang disebabkan oleh tingkat kebersihan kumbung yang rendah.',
            'image' => 'articles/article_pests.png',
        ]);

        Article::create([
            'title' => 'Cara Merawat Baglog Jamur Tiram di Rumah',
            'content' => 'Pastikan tempat penyimpanan tidak terkena sinar matahari langsung. Semprotkan air kabut 2-3 kali sehari pada permukaan baglog jika cuaca panas.',
            'image' => 'articles/article_home_care.png',
        ]);

        // Banner Seeding
        \App\Models\Banner::create([
            'image' => 'banners/banner_header.png',
        ]);

        // Rules for Rule-Based System
        Rule::create([
            'condition_temperature_min' => 30,
            'condition_location' => 'tertutup',
            'recommendation_text' => 'Suhu terlalu panas (>30°C). Pindahkan ke tempat yang lebih sejuk dan berventilasi. Lakukan penyemprotan kabut air 3x sehari.'
        ]);

        Rule::create([
            'condition_humidity_max' => 60,
            'recommendation_text' => 'Kelembapan kurang dari 60%. Tingkatkan kelembapan lingkungan dengan menyemprotkan air di sekitar lantai atau dinding rak baglog.'
        ]);

        Rule::create([
            'condition_lighting' => 'terang',
            'recommendation_text' => 'Cahaya terlalu terang. Jamur tiram menyukai tempat redup. Segera pindahkan baglog ke tempat yang teduh atau tutup dengan paranet.'
        ]);
        
        Rule::create([
            'condition_temperature_min' => 22,
            'condition_temperature_max' => 28,
            'condition_humidity_min' => 70,
            'condition_humidity_max' => 90,
            'recommendation_text' => 'Kondisi lingkungan sudah sangat ideal. Lakukan perawatan rutin biasa dengan penyiraman 1-2x sehari jika permukaan terlihat kering.'
        ]);
    }
}
