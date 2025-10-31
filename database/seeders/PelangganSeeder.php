<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pelanggan;

class PelangganSeeder extends Seeder
{
    public function run()
    {
        Pelanggan::insert([
            [
                'nama' => 'Budi Santoso',
                'alamat' => 'Jl. Merdeka No. 10, Jakarta',
                'email' => 'budi@gmail.com',
                'no_telepon' => '081234567890',
            ],
            [
                'nama' => 'Siti Aminah',
                'alamat' => 'Jl. Kenangan No. 5, Bandung',
                'email' => 'siti@gmail.com',
                'no_telepon' => '082234567891',
            ],
            [
                'nama' => 'Andi Wijaya',
                'alamat' => 'Jl. Anggrek No. 12, Surabaya',
                'email' => 'andi@gmail.com',
                'no_telepon' => '083345678912',
            ],
        ]);
    }
}
