<?php

namespace Database\Seeders;

use App\Models\Agenda;
use Illuminate\Database\Seeder;

class AgendaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Agenda::create([
            'title' => 'Rapat Koordinasi Pemerintahan Desa',
            'description' => 'Rapat koordinasi bulanan antara aparat desa dan masyarakat untuk membahas program-program desa.',
            'date' => now()->addDays(7)->toDateString(),
            'time' => '10:00:00',
            'location' => 'Kantor Desa',
        ]);

        Agenda::create([
            'title' => 'Pelatihan Keterampilan untuk Ibu Rumah Tangga',
            'description' => 'Program pelatihan keterampilan membuat kerajinan tangan dari bahan daur ulang.',
            'date' => now()->addDays(14)->toDateString(),
            'time' => '13:00:00',
            'location' => 'Balai Desa',
        ]);

        Agenda::create([
            'title' => 'Kegiatan Gotong Royong Pembersihan Saluran Irigasi',
            'description' => 'Kegiatan rutin pembersihan saluran irigasi melibatkan seluruh masyarakat desa.',
            'date' => now()->addDays(21)->toDateString(),
            'time' => '08:00:00',
            'location' => 'Saluran Irigasi Desa',
        ]);
    }
}
