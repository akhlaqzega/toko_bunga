<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Product::create([
            'name' => 'Buket Mawar Merah',
            'description' => 'Buket mawar merah segar berisi 20 tangkai, cocok untuk hadiah istimewa.',
            'price' => 250000.00,
            'stock' => 50,
            'image_url' => 'images/mawar-merah.jpg',
        ]);

        Product::create([
            'name' => 'Vas Bunga Lili Putih',
            'description' => 'Rangkaian bunga lili putih elegan dalam vas kaca, mempercantik ruangan.',
            'price' => 320000.00,
            'stock' => 30,
            'image_url' => 'images/lili-putih.jpg',
        ]);

        Product::create([
            'name' => 'Anggrek Bulan Pot',
            'description' => 'Tanaman anggrek bulan dalam pot keramik, tahan lama dan indah.',
            'price' => 185000.00,
            'stock' => 40,
            'image_url' => 'images/anggrek-bulan.jpg',
        ]);

        Product::create([
            'name' => 'Buket Tulip Pink',
            'description' => 'Buket tulip pink segar berisi 15 tangkai, memberikan kesan manis dan romantis.',
            'price' => 275000.00,
            'stock' => 25,
            'image_url' => 'images/tulip-pink.jpg',
        ]);

        Product::create([
            'name' => 'Buket Matahari Ceria',
            'description' => 'Bunga matahari segar dalam rangkaian ceria, cocok untuk hadiah ulang tahun.',
            'price' => 210000.00,
            'stock' => 35,
            'image_url' => 'images/matahari.jpg',
        ]);

        Product::create([
            'name' => 'Buket Campuran Elegan',
            'description' => 'Kombinasi mawar, lili, dan anggrek dalam satu buket indah.',
            'price' => 350000.00,
            'stock' => 20,
            'image_url' => 'images/campuran-elegan.jpg',
        ]);

        Product::create([
            'name' => 'Bunga Meja Daisy',
            'description' => 'Rangkaian bunga daisy putih dalam vas kecil, pas untuk meja kerja.',
            'price' => 150000.00,
            'stock' => 45,
            'image_url' => 'images/daisy.jpg',
        ]);

        Product::create([
            'name' => 'Box Mawar Biru',
            'description' => 'Kotak eksklusif berisi mawar biru langka, melambangkan cinta yang unik.',
            'price' => 400000.00,
            'stock' => 15,
            'image_url' => 'images/mawar-biru.jpg',
        ]);
    }
}
