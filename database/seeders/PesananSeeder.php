<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pesanan;

class PesananSeeder extends Seeder
{
    public function run()
    {
        Pesanan::insert([
            [
                'pelanggan_id' => 1,
                'tanggal_pesanan' => now()->subDays(3),
                'total_harga' => 8650000,
                'status' => 'selesai',
            ],
            [
                'pelanggan_id' => 2,
                'tanggal_pesanan' => now()->subDay(),
                'total_harga' => 500000,
                'status' => 'diproses',
            ],
        ]);
    }
}
