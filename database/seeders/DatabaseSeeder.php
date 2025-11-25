<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,      // Membuat Admin, Vendor (10), dan Customer (100)
            CategorySeeder::class,  // Membuat 10 Kategori Bertingkat
            ProductSeeder::class,   // Membuat 500 Produk (relasi ke vendor & kategori)
            OrderSeeder::class,     // Membuat 500 Pesanan (relasi ke user & produk)
            ReviewSeeder::class,    // Membuat 1000 Review (relasi ke user & produk yg dibeli)
        ]);
    }
}
