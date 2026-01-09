<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 12; $i++) {
            Gallery::create([
                'title' => 'Foto Kegiatan Desa ' . $i,
                'image' => 'placeholder-' . $i . '.jpg',
                'description' => 'Foto dokumentasi kegiatan desa ke-' . $i,
                'category' => 'Acara',
            ]);
        }
    }
}
