<?php

namespace Database\Seeders;

use App\Models\UMKM;
use Illuminate\Database\Seeder;

class UMKMSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        UMKM::create([
            'name' => 'Batik Tradisional Nusantara',
            'description' => 'Produk batik dengan desain tradisional yang dibuat dengan teknik tulis tangan dan warna alami.',
            'image' => null,
            'owner' => 'Ibu Siti Nurhaliza',
            'contact' => '082xxxxxxxx',
            'category' => 'Kerajinan',
        ]);

        UMKM::create([
            'name' => 'Keripik Ubi Renyah',
            'description' => 'Camilan tradisional dari ubi yang digoreng dengan bumbu spesial dan dikemas dalam kemasan menarik.',
            'image' => null,
            'owner' => 'Bapak Sugito',
            'contact' => '082xxxxxxxx',
            'category' => 'Makanan',
        ]);

        UMKM::create([
            'name' => 'Mebel Kayu Jati Berkualitas',
            'description' => 'Furniture dan perabotan rumah tangga dari kayu jati pilihan dengan desain modern dan tradisional.',
            'image' => null,
            'owner' => 'Bapak Ahmad',
            'contact' => '082xxxxxxxx',
            'category' => 'Furniture',
        ]);

        UMKM::create([
            'name' => 'Kerajinan Enceng Gondok',
            'description' => 'Tas, tikar, dan dekorasi rumah dari enceng gondok yang dianyam dengan indah dan berkualitas.',
            'image' => null,
            'owner' => 'Ibu Dwi Hastuti',
            'contact' => '082xxxxxxxx',
            'category' => 'Kerajinan',
        ]);
    }
}
