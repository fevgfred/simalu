<?php

namespace Database\Seeders;

use App\Models\Tourism;
use Illuminate\Database\Seeder;

class TourismSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Tourism::create([
            'name' => 'Telaga Indah',
            'description' => 'Danau alami yang indah dengan pemandangan alam yang menakjubkan, cocok untuk spot foto dan rekreasi keluarga.',
            'image' => null,
            'location' => 'Dusun Utara, Desa',
            'contact' => '082xxxxxxxx',
        ]);

        Tourism::create([
            'name' => 'Petualangan Kebun Teh',
            'description' => 'Perkebunan teh organik dengan area terbuka hijau yang luas. Pengunjung dapat belajar langsung tentang proses pengolahan teh.',
            'image' => null,
            'location' => 'Dusun Barat, Desa',
            'contact' => '082xxxxxxxx',
        ]);

        Tourism::create([
            'name' => 'Wisata Kuliner Tradisional',
            'description' => 'Kafe terbuka dengan menu makanan tradisional desa yang autentik dan lezat dengan bahan-bahan lokal pilihan.',
            'image' => null,
            'location' => 'Pusat Desa',
            'contact' => '082xxxxxxxx',
        ]);
    }
}
