<?php

namespace Database\Seeders;

use App\Models\GovernmentStructure;
use Illuminate\Database\Seeder;

class GovernmentStructureSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GovernmentStructure::create([
            'name' => 'Budi Santoso',
            'position' => 'Kepala Desa',
            'image' => null,
            'bio' => 'Kepala desa yang berdedikasi untuk pembangunan berkelanjutan dan kesejahteraan masyarakat desa.',
            'contact' => '082xxxxxxxx',
        ]);

        GovernmentStructure::create([
            'name' => 'Siti Nurhaliza',
            'position' => 'Sekretaris Desa',
            'image' => null,
            'bio' => 'Sekretaris desa yang bertanggung jawab atas administrasi dan ketatausahaan desa.',
            'contact' => '082xxxxxxxx',
        ]);

        GovernmentStructure::create([
            'name' => 'Ahmad Wijaya',
            'position' => 'Bendahara Desa',
            'image' => null,
            'bio' => 'Bendahara desa yang mengelola keuangan desa dengan transparan dan akuntabel.',
            'contact' => '082xxxxxxxx',
        ]);

        GovernmentStructure::create([
            'name' => 'Dwi Hastuti',
            'position' => 'Kepala Bagian Pembangunan',
            'image' => null,
            'bio' => 'Memimpin program-program pembangunan infrastruktur dan sosial di desa.',
            'contact' => '082xxxxxxxx',
        ]);
    }
}
