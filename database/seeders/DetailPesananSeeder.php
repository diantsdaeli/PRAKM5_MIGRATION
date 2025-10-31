<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DetailPesanan;

class DetailPesananSeeder extends Seeder
{
    public function run()
    {
        DetailPesanan::insert([
            [
            
                'produk_id' => 1,
                'jumlah' => 1,
                'harga_satuan' => 8500000,
                'subtotal' => 8500000,
            ],
            [
                
                'produk_id' => 2,
                'jumlah' => 1,
                'harga_satuan' => 150000,
                'subtotal' => 150000,
            ],
            [
                
                'produk_id' => 3,
                'jumlah' => 1,
                'harga_satuan' => 450000,
                'subtotal' => 450000,
            ],
        ]);
    }
}
