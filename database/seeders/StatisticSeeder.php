<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Statistic::create([
            'label' => 'Total Penduduk',
            'value' => 5250,
            'category' => 'Demografi',
        ]);

        Statistic::create([
            'label' => 'Kepala Keluarga',
            'value' => 1200,
            'category' => 'Demografi',
        ]);

        Statistic::create([
            'label' => 'UMKM Aktif',
            'value' => 45,
            'category' => 'Ekonomi',
        ]);

        Statistic::create([
            'label' => 'Petani',
            'value' => 680,
            'category' => 'Pekerjaan',
        ]);

        Statistic::create([
            'label' => 'Nelayan',
            'value' => 120,
            'category' => 'Pekerjaan',
        ]);

        Statistic::create([
            'label' => 'Pengrajin',
            'value' => 95,
            'category' => 'Pekerjaan',
        ]);
    }
}
