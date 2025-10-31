<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        Produk::insert([
            [
                'nama' => 'Laptop ASUS VivoBook',
                'harga' => 8500000,
                'stok' => 10,
                'deskripsi' => 'Laptop ringan untuk kebutuhan sehari-hari.',
            ],
            [
                'nama' => 'Mouse Logitech',
                'harga' => 150000,
                'stok' => 50,
                'deskripsi' => 'Mouse wireless ergonomis dan tahan lama.',
            ],
            [
                'nama' => 'Keyboard Mechanical',
                'harga' => 450000,
                'stok' => 30,
                'deskripsi' => 'Keyboard dengan switch biru clicky tactile.',
            ],
        ]);
    }
}
